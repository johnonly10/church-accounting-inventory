<?php

use App\Models\User;

// What each role may do. Every permission is a gate, so use can:name in routes and @can('name') in pages
return [
    'it.dashboard' => ['IT'],
    'it.users' => ['IT'],
    'it.logins' => ['IT'],
    'it.activity' => ['IT'],
    'it.system' => ['IT'],

    // Answer people who ask about their personal data
    'privacy.manage' => ['IT'],

    // Answer and assign tickets, and read internal notes
    'tickets.manage' => ['IT'],

    // Report a problem to IT
    'tickets.create' => array_values(array_diff(User::OFFICE_ROLES, ['IT'])),

    // Write news to everyone or to one group
    'announcements.send' => ['PASTOR', 'LEADER'],

    // Who gets which notifications in the bell. The admins of a ministry get those of their ministry
    'accounts.notify' => ['PASTOR', 'IT'],
    'security.notify' => ['PASTOR', 'IT'],
    'events.notify' => ['LEADER'],
    'messages.notify' => ['LEADER'],
    'finance.notify' => ['STAFF'],
];
