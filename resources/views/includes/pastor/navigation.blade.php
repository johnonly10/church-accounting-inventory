<x-navigation.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('pastor.index')"
    :current="request()->routeIs('pastor.index')" />

<x-navigation.sidebar-item title="Users" icon="fas fa-users" :route="route('pastor.users.index')"
    :current="request()->routeIs('pastor.users.*')" />


<x-navigation.sidebar-item title="Privacy Requests" icon="fas fa-lock" :route="route('pastor.privacy-requests.index')"
    :current="request()->routeIs('pastor.privacy-requests.*')" />

<x-navigation.sidebar-item title="Activity Log" icon="fas fa-list-ul" :route="route('pastor.activity')"
    :current="request()->routeIs('pastor.activity')" />
