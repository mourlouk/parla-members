<?php

namespace App\Http\Controllers;

use App\Models\BillingProfile;
use App\Models\MemberProfile;
use App\Models\MembershipPlan;
use App\Models\Subscription;
use App\Services\PaymentsProxy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Support\AccountDeletion;

class MembershipController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // e) profile view
    public function show()
    {
        $user = Auth::user();

        $plans = MembershipPlan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $activeSubscription = $user->currentSubscription()?->load('plan');
        $profile = $user->profile;

        $billing = $user->billingProfile()->first();

        $recentSubscriptions = $user->subscriptions()
            ->with('plan')
            ->latest()
            ->take(10)
            ->get();

        return view('membership.profile', compact(
            'user', 'plans', 'activeSubscription', 'billing', 'recentSubscriptions', 'profile'
        ));
    }

    // Start upgrade flow -> redirect to payments.parla.gr
    public function upgrade(Request $request, PaymentsProxy $proxy)
    {
        $request->validate([
            'plan_id' => ['required','integer','exists:membership_plans,id'],
        ]);

        $user = Auth::user();

        $plan = MembershipPlan::where('is_active', true)->findOrFail($request->integer('plan_id'));

        // Optional: prevent duplicate pending checkouts
        $pending = Subscription::where('user_id', $user->id)
            ->where('membership_plan_id', $plan->id)
            ->where('status', 'pending')
            ->whereNotNull('checkout_session_id')
            ->latest()
            ->first();

        $subscription = $pending ?: $proxy->createCheckoutForPlan($user->id, $plan);
        $subscription->load('plan');

        try {
            return redirect()->away($proxy->checkoutUrl($subscription));
        } catch (\RuntimeException $e) {
            report($e);

            return back()->with('error', __('Payment is not available at the moment. Please try again later.'));
        }
    }

    // Update billing profile fields
    public function updateProfile(Request $request)
    {
        $request->user()->profile()->updateOrCreate([], $request->validate(MemberProfile::rules()));

        return back()->with('status', __('Profile saved.'));
    }

    /** A one-time code that signs the Parla app in to this account. */
    public function linkApp(Request $request)
    {
        $profile = $request->user()->profile;

        if (!$profile?->isComplete()) {
            return back()->withErrors(['birth_year' => __('Save your profile before connecting the app.')]);
        }

        return back()->with('link_code', $profile->newLinkCode());
    }

    public function updateBilling(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['nullable','string','max:255'],
            'company' => ['nullable','string','max:255'],
            'vat_number' => ['nullable','string','max:50'],
            'address_line1' => ['nullable','string','max:255'],
            'address_line2' => ['nullable','string','max:255'],
            'city' => ['nullable','string','max:255'],
            'postal_code' => ['nullable','string','max:30'],
            'country_code' => ['nullable','string','size:2'],
            'billing_email' => ['nullable','email','max:255'],
        ]);

        $user = Auth::user();

        BillingProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('status', __('Billing info updated.'));
    }

    // “Cancel” just marks local subscription; your payments service should also cancel at provider.
    public function destroy(Request $request)
    {
        $request->validateWithBag('deletion', [
            'delete_password' => ['required', 'current_password'],
            'understood' => ['accepted'],
        ]);

        $user = $request->user();

        try {
            Auth::logout();
            AccountDeletion::delete($user);
        } catch (\RuntimeException $e) {
            Auth::login($user);

            return back()->with('error', $e->getMessage());
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', __('Your account has been deleted.'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => $data['password']]);
        // Whoever knew the old one may have connected a phone
        $request->user()->tokens()->delete();
        $request->session()->regenerate();

        return back()->with('status', __('Password changed. Connect your phone again.'));
    }
}
