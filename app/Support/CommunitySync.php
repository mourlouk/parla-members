<?php

namespace App\Support;

use App\Models\MemberProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Tells parla-communities when a member stops or resumes being premium, so
 * memberships lapse and come back, and when an account is deleted.
 */
class CommunitySync
{
    public static function member(MemberProfile $profile): bool
    {
        $premium = $profile->user->isPremium();

        if ($premium === $profile->communities_told_premium) {
            return true;
        }

        if (!self::send(['member_ref' => $profile->member_ref, 'premium' => $premium])) {
            return false;
        }

        $profile->forceFill(['communities_told_premium' => $premium])->save();

        return true;
    }

    /** Kept in deleted_members until communities has heard it. */
    public static function deleted(string $memberRef): bool
    {
        if (!self::send(['member_ref' => $memberRef, 'premium' => false, 'deleted' => true])) {
            return false;
        }

        DB::table('deleted_members')->where('member_ref', $memberRef)->delete();

        return true;
    }

    private static function send(array $message): bool
    {
        if ((string) config('members.pass_secret') === '') {
            return false;
        }

        $json = json_encode($message + ['sent_at' => now()->timestamp], JSON_THROW_ON_ERROR);

        try {
            $response = Http::timeout(5)->asForm()->post(rtrim(config('members.communities_url'), '/').'/api/webhooks/members', [
                'payload' => base64_encode($json),
                'sig' => MemberPass::sign($json),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Communities not reachable', ['error' => $e->getMessage()]);

            return false;
        }

        if (!$response->successful()) {
            Log::warning('Communities refused a status message', ['status' => $response->status()]);

            return false;
        }

        return true;
    }
}
