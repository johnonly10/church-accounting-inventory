@php
    $logo = \App\Models\Leader\Image::query()->where('type', 'logo')->where('is_active', true)->first();
    $logoPath = $logo?->path;
    $user = auth()->user();
@endphp

<nav class="sidebar">
    <div class="logo d-flex justify-content-between align-items-center">
        <a class="large_logo" href="{{ route($user?->roletype === 'LEADER' ? 'leader.dashboard.index' : 'staff.index') }}">
            @if (!empty($logoPath))
                <img src="{{ asset($logoPath) }}" alt="Logo">
            @else
                <img src="{{ asset('Images/logo.png') }}" alt="Logo">
            @endif
        </a>

        <div class="sidebar_close_icon d-lg-none">
            <i class="ti-close"></i>
        </div>
    </div>


    <ul id="sidebar_menu">
        @if ($user && $user->roletype === 'STAFF')
            <x-includes.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('staff.finance-dashboard.index')"
                :current="request()->routeIs('staff.index', 'staff.finance-dashboard.*')" />

            @php
                $menu = [
                    'Revenue' => [
                        'icon' => 'fas fa-coins',
                        'links' => [
                            ['Revenue', 'staff.revenues'],
                            ['Denominations', 'staff.revenue-cash-counts'],
                            ['Revenue Types', 'staff.revenue-types'],
                        ],
                    ],
                    'Expenses' => [
                        'icon' => 'fas fa-money-bill',
                        'links' => [['Expenses', 'staff.expenses'], ['Categories', 'staff.categories']],
                    ],
                    'Reports' => [
                        'icon' => 'fas fa-file-lines',
                        'links' => [
                            ['Revenue Report', 'staff.revenue-reports'],
                            ['Expense Report', 'staff.expense-reports'],
                            ['Finance Report', 'staff.finance-reports'],
                        ],
                    ],
                    'People' => [
                        'icon' => 'fas fa-users',
                        'links' => [
                            ['Users', 'staff.users'],
                            ['Leaders', 'staff.leaders'],
                            ['Departments', 'staff.departments'],
                            ['Ministries', 'staff.ministries'],
                            ['Positions', 'staff.positions'],
                        ],
                    ],
                ];
            @endphp

            @foreach ($menu as $group => $item)
                <x-includes.sidebar-item :title="$group" :icon="$item['icon']" :hasArrow="true">
                    @foreach ($item['links'] as [$label, $name])
                        <li>
                            <a href="{{ route($name . '.index') }}"
                                @if (request()->routeIs($name . '.*')) data-current="true" aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </x-includes.sidebar-item>
            @endforeach

            <x-includes.sidebar-item title="Signatures" icon="fas fa-signature" :route="route('staff.signatures.index')"
                :current="request()->routeIs('staff.signatures.*')" />
        @endif


        @if ($user && $user->roletype === 'LEADER')
            <x-includes.sidebar-item title="Dashboard" icon="fas fa-chart-line" :route="route('leader.dashboard.index')"
                :current="request()->routeIs('leader.dashboard.*')" />

            <x-includes.sidebar-item title="Events" icon="fas fa-calendar" :route="route('leader.events.index')"
                :current="request()->routeIs('leader.events.*')" />

            @php
                $menu = [
                    'Pepsol' => [
                        'icon' => 'fas fa-book-open',
                        'links' => [
                            ['Pepsol', 'leader.pepsol'],
                            ['Main Topic Names', 'leader.pepsol-names'],
                            ['Categories', 'leader.pepsol-categories'],
                            ['Types', 'leader.pepsol-types'],
                        ],
                    ],
                    'Pepsol Quiz' => [
                        'icon' => 'fas fa-file-signature',
                        'links' => [['Quizzes', 'leader.pepsol-quiz'], ['Results', 'leader.pepsol-results']],
                    ],
                ];
            @endphp

            @foreach ($menu as $group => $item)
                <x-includes.sidebar-item :title="$group" :icon="$item['icon']" :hasArrow="true">
                    @foreach ($item['links'] as [$label, $name])
                        <li>
                            <a href="{{ route($name . '.index') }}"
                                @if (request()->routeIs($name . '.*')) data-current="true" aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </x-includes.sidebar-item>
            @endforeach

            <x-includes.sidebar-item title="Images" icon="fas fa-image" :route="route('leader.images.index')"
                :current="request()->routeIs('leader.images.*')" />

            <x-includes.sidebar-item title="Contacts" icon="fas fa-envelope" :route="route('leader.contacts.index')"
                :current="request()->routeIs('leader.contacts.*')" />
        @endif


    </ul>
</nav>
