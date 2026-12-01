<?php

namespace App\Console\Commands;

use App\Models\MemberProfile;
use App\Models\Subscription;
use App\Support\CommunitySync;
use App\Support\Donations;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncMembers extends Command
{
    protected $signature = 'members:sync';

    protected $description = 'Mark ended subscriptions and tell communities whose premium status changed';

    /** After this many failures in a row communities is taken to be down. */
    private const GIVE_UP_AFTER = 5;

    public function handle(): int
    {
        Subscription::where('status', 'active')->whereNotNull('ends_at')->where('ends_at', '<=', now())->update(['status' => 'expired']);

        $current = fn ($query) => $query->current();
        $changed = MemberProfile::with('user')->where(fn ($query) => $query
            ->where(fn ($q) => $q->where('communities_told_premium', false)->whereHas('user.subscriptions', $current))
            ->orWhere(fn ($q) => $q->where('communities_told_premium', true)->whereDoesntHave('user.subscriptions', $current)));

        $failed = $inARow = 0;

        foreach ($changed->lazyById(200) as $profile) {
            if (CommunitySync::member($profile)) {
                $inARow = 0;

                continue;
            }
            $failed++;
            if (++$inARow >= self::GIVE_UP_AFTER) {
                break;
            }
        }

        // Deleted accounts communities has not heard about
        foreach (DB::table('deleted_members')->pluck('member_ref') as $memberRef) {
            if (!CommunitySync::deleted($memberRef)) {
                $failed++;
                break;
            }
        }

        foreach (Donations::enabled() ? DB::table('donation_forgets')->pluck('member_ref') : [] as $memberRef) {
            if (!Donations::forget($memberRef)) {
                $failed++;
                break;
            }
        }

        $this->info($failed ? 'Some members are still to be delivered.' : 'Communities is up to date.');

        return self::SUCCESS;
    }
}
