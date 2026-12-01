<?php

namespace App\Support;

use App\Models\MemberProfile;

/**
 * Vouches for a member, premium or not (experts in communities need not be), towards other Parla services:
 *
 *   base64url(JSON claims) . "." . hex HMAC-SHA256 of that first part
 *
 * Claims: sub (member reference, never an email), premium, age, gender, exp.
 * The same format is read by parla-communities.
 */
class MemberPass
{
    public static function issue(MemberProfile $profile): string
    {
        $body = self::encode([
            'sub' => $profile->member_ref,
            'premium' => $profile->user->isPremium(),
            'age' => $profile->age,
            'gender' => $profile->gender,
            'exp' => self::expiresAt(),
        ]);

        return $body.'.'.self::sign($body);
    }

    public static function expiresAt(): int
    {
        return now()->addMinutes(config('members.pass_minutes'))->timestamp;
    }

    public static function sign(string $text): string
    {
        return hash_hmac('sha256', $text, (string) config('members.pass_secret'));
    }

    private static function encode(array $claims): string
    {
        return rtrim(strtr(base64_encode(json_encode($claims, JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
    }
}
