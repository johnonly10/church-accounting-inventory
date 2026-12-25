<x-navigation.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('pastor.index')"
    :current="request()->routeIs('pastor.index')" />

<x-navigation.sidebar-item title="Users" icon="fas fa-users" :route="route('pastor.users.index')"
    :current="request()->routeIs('pastor.users.*')" />
