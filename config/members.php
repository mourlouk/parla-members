<?php

return [
    /*
    | Shared with parla-communities: signs the member pass and the premium
    | status messages. While empty, neither is issued.
    */
    'pass_secret' => env('PARLA_MEMBER_PASS_SECRET'),
    // How long a pass lasts, and the code that connects the app
    'pass_minutes' => (int) env('PARLA_PASS_MINUTES', 15),
    'app_code_minutes' => (int) env('PARLA_APP_CODE_MINUTES', 15),

// Premium does not renew, so members are emailed this many days before it ends. 0: no email
    'expiry_reminder_days' => (int) env('PARLA_EXPIRY_REMINDER_DAYS', 3),

    // How long the payments of a deleted account are kept, for the accounts
    'payment_record_years' => (int) env('PARLA_PAYMENT_RECORD_YEARS', 10),

    'communities_url' => env('PARLA_COMMUNITIES_URL', 'https://community.parla.gr'),

    // Shared with parla-donations and parla-communities. While empty, nothing about donations is shown
    'donations_secret' => env('PARLA_DONATIONS_SECRET'),
    'donations_url' => env('PARLA_DONATIONS_URL', 'https://donations.parla.gr'),
];
