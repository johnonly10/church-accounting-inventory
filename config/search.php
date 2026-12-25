<?php

/*
| What the search of the public site knows besides the lessons, modules and events in the database.
*/

return [
    // Pages that can be found, by words visitors may use for them.
    'pages' => [
        ['title' => 'Service times', 'text' => 'When we meet every week.', 'route' => 'contact.index', 'services' => true,
            'keywords' => 'schedule time hours when worship service sunday wednesday friday mass'],
        ['title' => 'Contact us', 'text' => 'Send a message, ask a question or request prayer.', 'route' => 'contact.index',
            'keywords' => 'message email phone number call help question inquiry prayer request visit'],
        ['title' => 'Where to find us', 'text' => 'Block 6 Section 2, 1st Street, Paradahan 1, Tanza, Cavite', 'route' => 'contact.index',
            'keywords' => 'address location map directions where tanza cavite paradahan church'],
        ['title' => 'Join a cellgroup', 'text' => 'Grow together in small groups with Bible study and fellowship.', 'route' => 'contact.index',
            'keywords' => 'cell group small groups bible study fellowship community member'],
        ['title' => 'About our church', 'text' => 'Our story, mission, vision and values.', 'route' => 'about',
            'keywords' => 'history story mission vision values beliefs believe emmanuel world mission founded'],
        ['title' => 'Our leaders', 'text' => 'Meet the pastors and leaders of the church.', 'route' => 'about',
            'keywords' => 'pastor pastors leader leadership team'],
        ['title' => 'Pepsol modules', 'text' => 'All discipleship modules and their lessons.', 'route' => 'pepsol.index',
            'keywords' => 'lesson lessons module course quiz study learn discipleship'],
        ['title' => 'All events', 'text' => 'Upcoming and past events of the church.', 'route' => 'events.index',
            'keywords' => 'event events gathering activity upcoming join calendar'],
        ['title' => 'Privacy policy', 'text' => 'What we collect and how we use it.', 'route' => 'privacy',
            'keywords' => 'data personal information cookies'],
        ['title' => 'Terms of use', 'text' => 'The terms for using this website.', 'route' => 'terms',
            'keywords' => 'rules conditions account'],
    ],

    // Words with the same meaning, so English finds the Filipino lessons and the other way around.
    'same' => [
        ['prayer', 'pray', 'praying', 'panalangin', 'dalangin'],
        ['salvation', 'saved', 'save', 'kaligtasan', 'ligtas'],
        ['repentance', 'repent', 'pagsisisi'],
        ['forgiveness', 'forgive', 'kapatawaran', 'patawad'],
        ['faith', 'believe', 'pananampalataya'],
        ['love', 'pag-ibig'],
        ['obedience', 'obey', 'pagsunod'],
        ['serve', 'serving', 'paglilingkod'],
        ['testimony', 'patotoo', 'pagpapatotoo'],
        ['gospel', 'ebanghelyo', 'evangelism', 'pag-eebanghelyo'],
        ['disciple', 'disipulo', 'alagad'],
        ['church', 'iglesia', 'simbahan'],
        ['jesus', 'hesus', 'christ', 'kristo', 'cristo'],
        ['god', 'diyos', 'dios'],
        ['lordship', 'lord', 'panginoon'],
        ['life', 'buhay'],
        ['word', 'salita'],
        ['grace', 'biyaya'],
        ['baptism', 'baptized', 'bautismo'],
        ['spirit', 'espiritu'],
        ['sin', 'sins', 'kasalanan'],
        ['matthew', 'mateo'],
        ['mark', 'marcos'],
        ['luke', 'lucas'],
        ['john', 'juan'],
        ['acts', 'gawa'],
        ['romans', 'roma'],
        ['community', 'komunidad'],
        ['youth', 'kabataan', 'teens'],
        ['kids', 'children', 'bata', 'posterity'],
        ['music', 'songs', 'musika'],
        ['time', 'schedule', 'oras', 'kailan', 'when'],
        ['where', 'location', 'address', 'saan'],
        ['event', 'gathering', 'activity'],
    ],

    // Too common to search for, unless nothing else was typed.
    'ignored' => ['a', 'an', 'the', 'of', 'in', 'on', 'to', 'is', 'are', 'and', 'or', 'for', 'about', 'with', 'how', 'what',
        'do', 'does', 'can', 'i', 'my', 'your', 'you', 'me', 'we', 'ang', 'ng', 'mga', 'sa', 'at', 'ay', 'na', 'ni', 'kay', 'si'],

    // Offered before a search and when nothing is found. One that finds nothing is not shown.
    'popular' => ['Prayer', 'Salvation', 'Forgiveness', 'Faith', 'Service times', 'Events', 'Cellgroup'],
];
