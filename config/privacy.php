<?php

/*
| Facts for the legal pages that only the church can give. While one is empty, the page shows a
| clearly marked place for it. Do not guess: ask the church, its lawyer or its Data Protection Officer.
*/

$days = fn(string $name) => is_numeric(env($name)) && (int) env($name) > 0 ? (int) env($name) : null;

return [
    'registered_name' => env('PRIVACY_REGISTERED_NAME'),
    'registration_number' => env('PRIVACY_REGISTRATION_NUMBER'),
    'office_address' => env('PRIVACY_OFFICE_ADDRESS'),
    'dpo_name' => env('PRIVACY_DPO_NAME'),
    'dpo_email' => env('PRIVACY_DPO_EMAIL'),
    'dpo_phone' => env('PRIVACY_DPO_PHONE'),

    // Shown on the pages. Set it when the church has approved the text.
    'effective_date' => env('PRIVACY_EFFECTIVE_DATE'),

    // Saved with every agreement. Raise it when the text of the pages changes in a way that matters.
    'version' => '2026-12-28',

    // People without an account confirm a request by email within this many hours.
    'confirm_hours' => 48,

    /*
    | How many days records are kept. Empty: nothing is deleted. Ask which records the law tells the church to keep
    | first. Finance records are never deleted by this.
    */
    'retention_days' => [
        'contacts' => $days('RETENTION_CONTACTS_DAYS'),
        'closed_applications' => $days('RETENTION_APPLICATIONS_DAYS'),
        'privacy_requests' => $days('RETENTION_PRIVACY_REQUESTS_DAYS'),
        'audit_logs' => $days('RETENTION_AUDIT_LOGS_DAYS'),
    ],
];
