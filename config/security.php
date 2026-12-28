<?php

// Security settings. Passwords and keys go in .env, never here

$list = fn(string $value) => array_values(array_filter(array_map('trim', explode(',', $value))));

return [
    'two_factor' => [
        // Office roles that must use a code from their phone, for example PASTOR,STAFF,LEADER,POSTERITY
        // They set it up at their next sign-in. It is optional for the others
        'required_roles' => $list(strtoupper((string) env('TWO_FACTOR_REQUIRED_ROLES', ''))),
    ],

    // Members confirm their email before they send forms
    'require_verified_email' => (bool) env('REQUIRE_VERIFIED_EMAIL', true),

    // "Remember me" for accounts that work in the back office
    'remember_office_accounts' => (bool) env('REMEMBER_OFFICE_ACCOUNTS', false),

    // For UserSeeder on a developer's computer only
    'seed_password' => env('SEED_PASSWORD'),

    'alerts' => [
        // Who gets the security emails. Empty: every pastor
        'emails' => $list((string) env('SECURITY_ALERT_EMAILS', '')),
        // The same alert is sent once in this many minutes, and never more than this many in a day
        'pause_minutes' => 60,
        'daily_limit' => 20,
        'failed_logins' => 10,
        'refused_pages' => 10,
    ],

    'headers' => [
        // Seconds browsers remember to use HTTPS only. Sent only on HTTPS pages. 0 turns it off
        'hsts' => (int) env('SECURITY_HSTS', 31536000),
        // enforce, report (browsers only warn in their console) or off
        'csp' => env('SECURITY_CSP', 'enforce'),
    ],

    'backup' => [
        // Made with php artisan backup:key. Keep a copy elsewhere, backups cannot be opened without it
        'key' => env('BACKUP_KEY'),
        'path' => env('BACKUP_PATH', storage_path('app/backups')),
        // The newest backup is never removed
        'keep_days' => (int) env('BACKUP_KEEP_DAYS', 14),
    ],
];
