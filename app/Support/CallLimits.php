<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * The call limits, as parla-match enforces them. They are set there; this only
 * asks, so that what the pages say stays true.
 */
class CallLimits
{
    private const KEY = 'parla.call_limits';

    public static function current(): array
    {
        if ($cached = Cache::get(self::KEY)) {
            return $cached;
        }

        try {
            $response = Http::timeout(2)->acceptJson()->get(rtrim((string) config('parla.match_url'), '/').'/api/limits');

            if ($response->successful() && is_numeric($response->json('free_minutes'))) {
                $limits = array_map('intval', collect($response->json())->only(['free_minutes', 'extension_minutes', 'premium_minutes'])->all());
                Cache::put(self::KEY, $limits, 600);

                return $limits;
            }
        } catch (\Throwable $e) {
            report($e);
        }

        // Matching cannot be asked: use the defaults, and try again in a minute
        Cache::put(self::KEY, config('parla.default_calls'), 60);

        return config('parla.default_calls');
    }
}
