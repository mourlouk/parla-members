<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Models\MembershipPlan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\PlaceReady;
use App\Support\CommunitySync;
use App\Support\Donations;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** parla-donations gives a member premium from a donor's gift. */
class DonationsWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = Donations::read($request);

        if (!$data || ($data['purpose'] ?? null) !== 'grant') {
            Log::warning('Donations message refused');

            return response()->json(['error' => 'Bad message'], 403);
        }

        $grant = (string) ($data['grant'] ?? '');
        $from = Carbon::createFromTimestamp((int) ($data['from'] ?? 0));
        $until = Carbon::createFromTimestamp((int) ($data['until'] ?? 0));

        // One month, beginning soon: anything else is a mistake
        if ($grant === '' || $until <= $from || $until > $from->copy()->addDays(32) || $until > now()->addDays(65)) {
            return response()->json(['error' => 'Bad grant'], 422);
        }

        $profile = MemberProfile::where('member_ref', (string) ($data['member_ref'] ?? ''))->first();

        if (!$profile) {
            return $this->no('unknown');
        }

        $plan = MembershipPlan::where('billing_months', 1)->orderByDesc('is_active')->orderBy('sort_order')->firstOrFail();

        $result = DB::transaction(function () use ($profile, $plan, $grant, $from, $until, $data) {
            // Members take turns with their own payments, so that periods do not overlap
            User::whereKey($profile->user_id)->lockForUpdate()->firstOrFail();

            // Sent again because our answer was lost
            if (Subscription::where('provider', Subscription::DONATION)->where('provider_order_id', $grant)->exists()) {
                return 'already';
            }
            if ($until <= now()) {
                return 'expired';
            }
            if (!$profile->isComplete()) {
                return 'incomplete';
            }

            $paidUntil = Subscription::where('user_id', $profile->user_id)->current()->max('ends_at');
            if ($paidUntil && Carbon::parse($paidUntil) > $from->copy()->addDay()) {
                return 'has_premium';
            }

            Subscription::create([
                'user_id' => $profile->user_id,
                'membership_plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => $until,
                'provider' => Subscription::DONATION,
                'provider_order_id' => $grant,
                'meta' => ['community' => mb_substr((string) ($data['community'] ?? ''), 0, 255)],
            ]);

            return 'given';
        });

        if (!in_array($result, ['given', 'already'], true)) {
            return $this->no($result);
        }

        CommunitySync::member($profile->load('user'));

        if ($result === 'given' && ($data['first'] ?? false) === true) {
            try {
                $profile->user->notify(new PlaceReady((string) ($data['community'] ?? ''), $until));
            } catch (\Throwable $e) {
                report($e); // the page says it too
            }
        }

        return response()->json(['given' => true]);
    }

    private function no(string $reason)
    {
        return response()->json(['given' => false, 'reason' => $reason]);
    }
}
