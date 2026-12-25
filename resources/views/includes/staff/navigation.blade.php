<x-navigation.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('staff.finance-dashboard.index')"
    :current="request()->routeIs('staff.index', 'staff.finance-dashboard.*')" />

<x-navigation.sidebar-group title="Revenue" icon="fas fa-coins" :links="[
    ['Revenue', 'staff.revenues'],
    ['Denominations', 'staff.revenue-cash-counts'],
    ['Revenue Types', 'staff.revenue-types'],
]" />

<x-navigation.sidebar-group title="Expenses" icon="fas fa-money-bill" :links="[
    ['Expenses', 'staff.expenses'],
    ['Categories', 'staff.categories'],
]" />

<x-navigation.sidebar-group title="Reports" icon="fas fa-file-lines" :links="[
    ['Revenue Report', 'staff.revenue-reports'],
    ['Expense Report', 'staff.expense-reports'],
    ['Finance Report', 'staff.finance-reports'],
]" />

<x-navigation.sidebar-group title="People" icon="fas fa-users" :links="[
    ['Users', 'staff.users'],
    ['Leaders', 'staff.leaders'],
    ['Departments', 'staff.departments'],
    ['Ministries', 'staff.ministries'],
    ['Positions', 'staff.positions'],
]" />

<x-navigation.sidebar-item title="Signatures" icon="fas fa-signature" :route="route('staff.signatures.index')"
    :current="request()->routeIs('staff.signatures.*')" />
