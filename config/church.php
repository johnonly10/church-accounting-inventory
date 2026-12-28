<?php

/*
| Public facts about the church. The page head, JSON-LD, llms.txt, the footer
| and the MCP tools all read from here, so edit them in one place.
*/

return [
    'name' => 'Emmanuel World Mission Church',

    // The address people open. The links in emails go here.
    'website' => env('CHURCH_WEBSITE', 'https://ewmchurch.site'),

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

    // Made by itself for the ministries, this many weeks ahead. A change here counts for weeks that are not made yet.
    'weekly' => [
        'weeks' => 4,

        // For music, dance, media, maintenance and ushering.
        'sunday' => ['name' => 'Sunday Service', 'from' => '09:00', 'to' => '11:00', 'location' => 'Main Hall'],

        // For posterity. When registration is open, parents can register their children right away.
        'saturday' => ['name' => 'Saturday Event', 'from' => '09:00', 'to' => '12:00', 'location' => 'Main Hall', 'registration_open' => true],
    ],
];
