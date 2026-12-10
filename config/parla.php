<?php

return [
    // The other parla.gr sites, for the header and footer
    'sites' => [
        'main' => env('PARLA_MAIN_URL', 'https://parla.gr'),
        'app' => env('PARLA_TALK_URL', 'https://app.parla.gr'),
        'members' => env('PARLA_MEMBERS_SITE_URL', 'https://members.parla.gr'),
        'communities' => env('PARLA_COMMUNITIES_SITE_URL', 'https://community.parla.gr'),
        'ads' => env('PARLA_ADS_URL', 'https://ads.parla.gr'),
    ],

    // parla-match sets and enforces the call limits; pages ask it
    'match_url' => env('PARLA_MATCH_URL', 'https://match.parla.gr'),

    // Shown only while parla-match cannot be reached: keep in step with it
    'default_calls' => [
        'free_minutes' => (int) env('PARLA_FREE_CALL_MINUTES', 10),
        'extension_minutes' => (int) env('PARLA_CALL_EXTENSION_MINUTES', 5),
        'premium_minutes' => (int) env('PARLA_PREMIUM_CALL_MINUTES', 45),
    ],
];
