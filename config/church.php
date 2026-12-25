<?php

/*
| Public facts about the church. The page head, JSON-LD, llms.txt, the footer
| and the MCP tools all read from here, so edit them in one place.
*/

return [
    'name' => 'Emmanuel World Mission Church',
    'description' => 'Emmanuel World Mission Church is a Christ-centered church family in Tanza, Cavite, Philippines, committed to loving God, loving people, and making disciples.',
    'founded' => '1987',

    // Left out of the site's structured data until set in .env.
    'phone' => env('CHURCH_PHONE'),
    'email' => env('CHURCH_EMAIL'),

    'address' => [
        'street' => 'Block 6 Section 2, 1st Street, Paradahan 1',
        'city' => 'Tanza',
        'region' => 'Cavite',
        'country' => 'PH',
    ],

    // Official profiles (Facebook, Instagram, YouTube, Google Business, ...).
    'profiles' => [
        'https://www.facebook.com/emmanuelworldmissionchurch',
    ],

    'services' => [
        ['day' => 'Sunday', 'time' => '09:00'],
        ['day' => 'Wednesday', 'time' => '19:00'],
        ['day' => 'Friday', 'time' => '19:30'],
    ],
];
