<?php

namespace App\Support;

use App\Models\PaymentRecord;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Erases an account. Name, email, password, profile, billing details and app
 * sign-ins go at once. Of the payments only what an accountant needs is kept.
 */
class AccountDeletion
{
    public static function delete(User $user): void
    {
        // This database is shared with parla-payments, whose administrators are users too
        if (Schema::hasColumn('users', 'is_admin') && $user->is_admin) {
            throw new RuntimeException('Administrator accounts cannot be deleted here.');
        }

        $memberRef = $user->profile?->member_ref;

        DB::transaction(function () use ($user, $memberRef) {
            // What a donor paid for is no payment of this member
            foreach ($user->subscriptions()->where('provider', '!=', Subscription::DONATION)->with('plan')->get() as $subscription) {
                // Never paid ones are kept briefly: the money may still arrive
                PaymentRecord::updateOrCreate(['source_reference' => (string) $subscription->checkout_session_id ?: "subscription-{$subscription->id}"], [
                    'plan_code' => $subscription->plan?->code,
                    'amount_cents' => $subscription->meta['amount_cents'] ?? $subscription->plan?->price_cents ?? 0,
                    'currency' => $subscription->plan?->currency ?? 'EUR',
                    'provider_order_id' => $subscription->provider_order_id,
                    'status' => $subscription->starts_at ? ($subscription->status === 'refunded' ? 'refunded' : 'paid') : 'unpaid',
                    'paid_at' => $subscription->starts_at,
                ]);
            }

            if ($memberRef) {
                DB::table('deleted_members')->updateOrInsert(['member_ref' => $memberRef], ['created_at' => now(), 'updated_at' => now()]);
                if (Donations::enabled()) {
                    DB::table('donation_forgets')->updateOrInsert(['member_ref' => $memberRef], ['created_at' => now(), 'updated_at' => now()]);
                }
            }

            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->cookieConsent()->delete();
            $user->billingProfile()->delete();
            $user->subscriptions()->delete();
            $user->profile()->delete();
            $user->delete();
        });

        if ($memberRef) {
            CommunitySync::deleted($memberRef);
            if (Donations::enabled()) {
                Donations::forget($memberRef);
            }
        }
    }
}
