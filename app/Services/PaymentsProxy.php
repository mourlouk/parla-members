<?php

namespace App\Services;

use App\Models\MembershipPlan;
use App\Models\Subscription;
use Illuminate\Support\Str;

class PaymentsProxy
{
    /**
     * Creates a pending subscription locally (members app) and returns it.
     * The actual payment/activation happens via payments.parla.gr -> (mock/live) -> webhook back.
     */
    public function createCheckoutForPlan(int $userId, MembershipPlan $plan): Subscription
    {
        return Subscription::create([
            'user_id' => $userId,
            'membership_plan_id' => $plan->id,
            'status' => 'pending',
            'checkout_session_id' => (string) Str::uuid(), // becomes source_reference
            'provider' => '2checkout',
        ]);
    }

    /**
     * Builds redirect URL to payments.parla.gr with a signed payload.
     */
    public function checkoutUrl(Subscription $subscription): string
    {
        $subscription->loadMissing('plan');

        $base = rtrim((string) config('payments.proxy_base_url'), '/');
        if ($base === '') {
            throw new \RuntimeException('Missing payments.proxy_base_url');
        }

        $amountCents = (int) ($subscription->plan->price_cents ?? 0);
        $currency    = (string) ($subscription->plan->currency ?? 'EUR');

        // Payload format EXACTLY as expected by payments.parla.gr CheckoutController
        $payload = [
            'source_app' => 'members.parla.gr',

            'source_user_id'   => (string) $subscription->user_id,
            'source_reference' => (string) $subscription->checkout_session_id,

            'purpose' => 'membership',
            'plan_code' => (string) ($subscription->plan->code ?? $subscription->plan->id),

            'currency' => $currency,
            'amount_cents' => $amountCents,

            // payments.parla.gr will POST the result here (server-to-server)
            // MUST be publicly accessible by payments.parla.gr
            'source_webhook_url' => route('webhooks.payments.membership', [], true),

            // where to send the buyer’s browser after flow
            'success_return_url' => route('membership.profile', ['payment' => 'success'], true),
            'cancel_return_url'  => route('membership.profile', ['payment' => 'cancelled'], true),
            'fail_return_url'    => route('membership.profile', ['payment' => 'failed'], true),
        ];

        // Encode JSON (this exact string is what gets signed/verified)
        $payloadJson = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($payloadJson === false) {
            throw new \RuntimeException('Failed to JSON encode payment payload: ' . json_last_error_msg());
        }

        // IMPORTANT: use the SAME secret key name as payments.parla.gr uses
        $secret = (string) config('payments.shared_secret');
        if ($secret === '') {
            throw new \RuntimeException('Missing payments.shared_secret');
        }

        $sig = hash_hmac('sha256', $payloadJson, $secret);

        return $base . '/checkout?' . http_build_query([
            'payload' => base64_encode($payloadJson),
            'sig'     => $sig,
        ]);
    }
}
