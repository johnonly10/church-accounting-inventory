{{-- The menu of a ministry. Needs $area, like 'music'. --}}
@php
    $links = [
        'music' => [
            'events' => ['Events and Lineups', 'fas fa-music'],
            'practices' => ['Practices', 'fas fa-calendar'],
        ],
        'dance' => [
            'assignments' => ['Events and Dancers', 'fas fa-music'],
            'practices' => ['Practices', 'fas fa-calendar'],
        ],
        'media' => [
            'assignments' => ['Assignments', 'fas fa-video'],
            'tasks' => ['Tasks', 'fas fa-list-check'],
        ],
        'maintenance' => [
            'tasks' => ['Tasks', 'fas fa-screwdriver-wrench'],
        ],
        'posterity' => [
            'events' => ['Events', 'fas fa-calendar'],
            'attendance' => ['Attendance', 'fas fa-clipboard-check'],
            'registrations' => ['Registrations', 'fas fa-clipboard-list'],
            'participants' => ['Children', 'fas fa-child'],
            'notifications' => ['Emails to Parents', 'fas fa-envelope'],
        ],
    ][$area] + [
        'members' => ['Members', 'fas fa-users'],
        'applications' => ['Applications', 'fas fa-user-plus'],
    ];
@endphp

<x-navigation.sidebar-item title="Dashboard" icon="fas fa-house" :route="route($area . '.dashboard')" :current="request()->routeIs($area . '.dashboard')" />

@foreach ($links as $name => [$title, $icon])
    <x-navigation.sidebar-item :title="$title" :icon="$icon" :route="route($area . '.' . $name . '.index')" :current="request()->routeIs($area . '.' . $name . '.*')" />
@endforeach
