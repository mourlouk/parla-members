<?php

namespace App\Http\Controllers;

use App\Models\PaymentRecord;
use App\Models\Subscription;
use App\Support\CommunitySync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** parla-payments reports here what happened to a membership payment. */
class PaymentsWebhookController extends Controller
{
    public function membershipCallback(Request $request)
    {
        $secret = (string) (config('parla.proxy_shared_secret') ?: config('payments.shared_secret'));
        $json = base64_decode((string) $request->input('payload'), true);

        // Nothing about the secret or the expected signature is ever logged
        if ($secret === '' || !$json || !hash_equals(hash_hmac('sha256', $json, $secret), (string) $request->input('sig'))) {
            return $this->refuse(403, 'Bad signature');
        }

        $data = json_decode($json, true);
        if (!is_array($data) || ($data['purpose'] ?? null) !== 'membership') {
            return $this->refuse(400, 'Wrong purpose');
        }

        // The mock checkout lets anyone "pay"; never accept it on a real server
        if (!empty($data['mock']) && !app()->environment('local', 'testing')) {
            return $this->refuse(403, 'Mock payments are not accepted here');
        }

        $status = ($data['status'] ?? null) === 'cancelled' ? 'canceled' : ($data['status'] ?? null);
        if (!in_array($status, ['paid', 'failed', 'canceled'], true)) {
            return $this->refuse(400, 'Unknown status');
        }

        $outcome = DB::transaction(function () use ($data, $status) {
            $subscription = Subscription::with('plan')
                ->where('checkout_session_id', (string) ($data['source_reference'] ?? ''))
                ->lockForUpdate()
                ->first();

            if (!$subscription) {
                return $this->forDeletedAccount((string) ($data['source_reference'] ?? ''), $status, $data);
            }

            // A checkout is paid once. Repeats and late messages change nothing.
            // Already paid for once. parla-payments says "failed" afterwards only
            // for a refund, reversal or fraud decision on that order.
            if ($subscription->starts_at && $subscription->status !== 'refunded') {
                if ($status === 'failed' && $this->boughtWith($subscription, $data)) {
                    $subscription->refund();
                    Log::warning('Membership payment refunded', ['subscription' => $subscription->id]);
                }

                return $subscription;
            }
            if ($subscription->status === 'refunded' && $status !== 'paid') {
                return $subscription;
            }

            if ($status === 'paid') {
                if ((int) ($data['amount_cents'] ?? 0) < $subscription->plan->price_cents
                    || strtoupper((string) ($data['currency'] ?? '')) !== strtoupper($subscription->plan->currency)) {
                    return $this->refuse(422, 'Amount does not match the plan');
                }

                $subscription->activate([
                    'provider_order_id' => $data['provider_order_id'] ?? null,
                    'meta' => array_filter(array_intersect_key($data, array_flip(['proxy_session_id', 'provider_refno', 'amount_cents', 'currency', 'mock']))),
                ]);
            } else {
                $subscription->update(['status' => $status === 'failed' ? 'past_due' : 'canceled']);
            }

            return $subscription;
        });

        if (!$outcome instanceof Subscription) {
            return $outcome;
        }

        // Tell communities straight away; the scheduled sync retries if this fails
        if ($profile = $outcome->user->profile) {
            CommunitySync::member($profile);
        }

        return response()->json(['ok' => true]);
    }

    private function forDeletedAccount(string $reference, string $status, array $data)
    {
        $record = PaymentRecord::where('source_reference', $reference)->lockForUpdate()->first();

        if (!$record) {
            return $this->refuse(404, 'Unknown subscription reference');
        }

        if ($status === 'paid' && !$record->paid_at) {
            // Money arrived after the account was deleted: someone has to refund it
            Log::error('Payment received for a deleted account, refund it', ['order' => $data['provider_order_id'] ?? null]);
            $record->update(['status' => 'refund_due', 'paid_at' => now(), 'provider_order_id' => $data['provider_order_id'] ?? null]);
        } elseif ($status === 'failed' && $record->paid_at) {
            $record->update(['status' => 'refunded']);
        }

        return response()->json(['ok' => true]);
    }

    // A refund of some other charge for the same order must not touch this one
    private function boughtWith(Subscription $subscription, array $data): bool
    {
        foreach ([[$subscription->meta['provider_refno'] ?? null, $data['provider_refno'] ?? null],
            [$subscription->provider_order_id, $data['provider_order_id'] ?? null]] as [$ours, $theirs]) {
            if (filled($ours) && filled($theirs)) {
                return (string) $ours === (string) $theirs;
            }
        }

        return true;
    }

    private function refuse(int $status, string $reason)
    {
        Log::warning('Membership payment callback refused: '.$reason);

        return response()->json(['ok' => false, 'error' => $reason], $status);
    }
}
