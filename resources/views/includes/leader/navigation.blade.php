<x-navigation.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('leader.dashboard.index')"
    :current="request()->routeIs('leader.dashboard.*')" />

<x-navigation.sidebar-item title="Events" icon="fas fa-calendar" :route="route('leader.events.index')"
    :current="request()->routeIs('leader.events.*')" />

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
