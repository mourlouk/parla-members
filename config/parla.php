<?php

return [
    // parla-match sets and enforces the call limits; pages ask it
    'match_url' => env('PARLA_MATCH_URL', 'https://match.parla.gr'),

    // Shown only while parla-match cannot be reached: keep in step with it
    'default_calls' => [
        'free_minutes' => (int) env('PARLA_FREE_CALL_MINUTES', 10),
        'extension_minutes' => (int) env('PARLA_CALL_EXTENSION_MINUTES', 5),
        'premium_minutes' => (int) env('PARLA_PREMIUM_CALL_MINUTES', 45),
    ],
];
