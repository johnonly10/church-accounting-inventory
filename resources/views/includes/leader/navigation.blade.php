<x-navigation.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('leader.dashboard.index')"
    :current="request()->routeIs('leader.dashboard.*')" />

<x-navigation.sidebar-group title="Events" icon="fas fa-calendar" :links="[
    ['Events', 'leader.events'],
    ['Event Details', 'leader.event-details'],
]" />

<x-navigation.sidebar-group title="People" icon="fas fa-users" :links="[
    ['Users', 'leader.users'],
    ['Leaders', 'leader.leaders'],
    ['Departments', 'leader.departments'],
    ['Ministries', 'leader.ministries'],
    ['Positions', 'leader.positions'],
]" />

<x-navigation.sidebar-group title="Pepsol" icon="fas fa-book-open" :links="[
    ['Pepsol', 'leader.pepsol'],
    ['Main Topic Names', 'leader.pepsol-names'],
    ['Categories', 'leader.pepsol-categories'],
    ['Types', 'leader.pepsol-types'],
]" />

<x-navigation.sidebar-group title="Pepsol Quiz" icon="fas fa-file-signature" :links="[
    ['Quizzes', 'leader.pepsol-quiz'],
    ['Results', 'leader.pepsol-results'],
]" />

<x-navigation.sidebar-item title="Images" icon="fas fa-image" :route="route('leader.images.index')"
    :current="request()->routeIs('leader.images.*')" />

<x-navigation.sidebar-item title="Contacts" icon="fas fa-envelope" :route="route('leader.contacts.index')"
    :current="request()->routeIs('leader.contacts.*')" />
