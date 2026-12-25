<x-navigation.sidebar-item title="Dashboard" icon="fas fa-house" :route="route('ushering.dashboard')" :current="request()->routeIs('ushering.dashboard')" />
<x-navigation.sidebar-item title="Seating Plans" icon="fas fa-chair" :route="route('ushering.seating-plans.index')"
    :current="request()->routeIs('ushering.seating-plans.*')" />

<x-navigation.sidebar-item title="Members" icon="fas fa-users" :route="route('ushering.members.index')"
    :current="request()->routeIs('ushering.members.*')" />
<x-navigation.sidebar-item title="Applications" icon="fas fa-user-plus" :route="route('ushering.applications.index')"
    :current="request()->routeIs('ushering.applications.*')" />
