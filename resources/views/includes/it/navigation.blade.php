@foreach ([
    ['it.dashboard', 'Dashboard', 'fas fa-chart-line', 'it.dashboard', 'it.dashboard'],
    ['it.users', 'User Monitoring', 'fas fa-users', 'it.users.index', 'it.users.*'],
    ['it.logins', 'Login Activities', 'fas fa-right-to-bracket', 'it.logins.index', 'it.logins.*'],
    ['tickets.manage', 'Support Tickets', 'fas fa-headset', 'it.tickets.index', 'it.tickets.*'],
    ['privacy.manage', 'Privacy Requests', 'fas fa-lock', 'it.privacy-requests.index', 'it.privacy-requests.*'],
    ['it.system', 'System Monitoring', 'fas fa-server', 'it.system.index', 'it.system.*'],
    ['it.activity', 'Activity Logs', 'fas fa-list-ul', 'it.activity.index', 'it.activity.*'],
] as [$permission, $title, $icon, $name, $pages])
    @can($permission)
        <x-navigation.sidebar-item :title="$title" :icon="$icon" :route="route($name)" :current="request()->routeIs($pages)" />
    @endcan
@endforeach

<x-navigation.sidebar-item title="Profile" icon="fas fa-user" :route="route('profile.index')" :current="request()->routeIs('profile.*', 'security.*')" />
