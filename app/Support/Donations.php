<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Talks to parla-donations, where donors pay the premium of people who want to
 * take part in a community. It knows members only by their reference.
 *
 * Messages: payload = base64 JSON, sig = hex HMAC-SHA256 of that JSON. Each
 * names its receiver and is good for ten minutes.
 */
class Donations
{
    public static function enabled(): bool
    {
        return (string) config('members.donations_secret') !== '' && (string) config('members.donations_url') !== '';
    }

    /** The answer, or null when there was none. */
    public static function send(string $purpose, string $memberRef, array $data = []): ?array
    {
        if (!self::enabled()) {
            return null;
        }

        $json = json_encode(['to' => 'donations', 'sent_at' => now()->timestamp, 'purpose' => $purpose, 'member_ref' => $memberRef] + $data, JSON_THROW_ON_ERROR);

        try {
            return Http::timeout(15)->acceptJson()->asForm()->post(rtrim(config('members.donations_url'), '/').'/api/webhooks/members', [
                'payload' => base64_encode($json),
                'sig' => self::sign($json),
            ])->throw()->json();
        } catch (\Throwable $e) {
            Log::warning('Donations not reachable', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /** A message from donations, or null unless it is genuine, fresh and meant for us. */
    public static function read(Request $request): ?array
    {
        $json = base64_decode((string) $request->input('payload'), true);

        if ((string) config('members.donations_secret') === '' || !$json || !hash_equals(self::sign($json), (string) $request->input('sig'))) {
            return null;
        }

        $data = json_decode($json, true);

        return is_array($data) && ($data['to'] ?? null) === 'members' && abs(now()->timestamp - (int) ($data['sent_at'] ?? 0)) <= 600 ? $data : null;
    }

    /** A deleted account. Kept in donation_forgets until donations has heard it. */
    public static function forget(string $memberRef): bool
    {
        if (self::send('forget', $memberRef) === null) {
            return false;
        }

        DB::table('donation_forgets')->where('member_ref', $memberRef)->delete();

        return true;
    }

    private static function sign(string $json): string
    {
        return hash_hmac('sha256', $json, (string) config('members.donations_secret'));
    }
}
