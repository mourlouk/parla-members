<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Services\PaymentsProxy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $plans = MembershipPlan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('auth.register', compact('plans'));
    }

    public function register(Request $request, PaymentsProxy $proxy)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','confirmed','min:8'],
            'adult' => ['accepted'], // Parla is for adults only
            'plan_id' => ['nullable','integer','exists:membership_plans,id'],
            'skip_payment' => ['nullable','boolean'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        // If user chose "create account first" OR no plan selected, go to membership page
        if (!empty($data['skip_payment']) || empty($data['plan_id'])) {
            return redirect()->intended(route('membership.profile'));
        }

        // Start premium checkout immediately
        $plan = MembershipPlan::findOrFail((int) $data['plan_id']);
        $subscription = $proxy->createCheckoutForPlan($user->id, $plan);
        $subscription->load('plan');

        try {
            return redirect()->away($proxy->checkoutUrl($subscription));
        } catch (\RuntimeException $e) {
            report($e);

            // The account exists by now: say so instead of failing
            return redirect()->route('membership.profile')
                ->with('error', __('Your account is ready. Payment is not available at the moment; please try again later.'));
        }
    }
}
