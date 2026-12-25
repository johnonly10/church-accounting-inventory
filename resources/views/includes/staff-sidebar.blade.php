@php
    $logo = \App\Models\Image::query()->where('type', 'logo')->where('is_active', true)->first();
    $logoPath = $logo?->path;
    $user = auth()->user();
@endphp

<nav class="sidebar">
    <div class="logo d-flex justify-content-between align-items-center">
        <a class="large_logo" href="{{ route('staff.index') }}">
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


        @if ($user->roletype === 'LEADER')
            <x-includes.sidebar-item title="Dashboard" icon="fas fa-chart-line" :hasArrow="true">
                <li><a href="{{ route('leader.dashboard.index') }}">Leader Dashboard</a></li>
            </x-includes.sidebar-item>

            <x-includes.sidebar-item title="Events" icon="fas fa-solid fa-calendar" :hasArrow="true">
                <li><a href="{{ route('leader.events.index') }}">Events </a></li>
                <li><a href="{{ route('leader.events.create') }}"> Add Events</a></li>
            </x-includes.sidebar-item>

            {{-- <x-includes.sidebar-item title="Categories" icon="fas fa-tags" :hasArrow="true">
                <li><a href="{{ route('leader.pepsol-categories.index') }}">Categories </a></li>
                <li><a href="{{ route('leader.pepsol-categories.create') }}"> Add Category</a></li>
            </x-includes.sidebar-item>

            <x-includes.sidebar-item title="Types" icon="fas fa-layer-group" :hasArrow="true">

            </x-includes.sidebar-item> --}}

            <x-includes.sidebar-item title="Pepsol" icon="fas fa-book-open" :hasArrow="true">
                <li><a href="{{ route('leader.pepsol-categories.index') }}">Categories </a></li>
                <li><a href="{{ route('leader.pepsol-categories.create') }}"> Add Category</a></li>

                <li class="sidebar-divider"></li>

                <li><a href="{{ route('leader.pepsol-types.index') }}">Types </a></li>
                <li><a href="{{ route('leader.pepsol-types.create') }}"> Add Type</a></li>

                <li class="sidebar-divider"></li>

                <li><a href="{{ route('leader.pepsol-names.index') }}">Main Topic Names </a></li>
                <li><a href="{{ route('leader.pepsol-names.create') }}"> Add Main Topic Names</a></li>

                <li class="sidebar-divider"></li>

                <li><a href="{{ route('leader.pepsol.index') }}">Pepsol </a></li>
                <li><a href="{{ route('leader.pepsol.create') }}"> Add Pepsol</a></li>
            </x-includes.sidebar-item>



            <x-includes.sidebar-item title="Pepsol Quiz" icon="fas fa-file-signature" :hasArrow="true">
                <li><a href="{{ route('leader.pepsol-quiz.index') }}">Quiz </a></li>
                <li><a href="{{ route('leader.pepsol-quiz.create') }}"> Add Quiz</a></li>
            </x-includes.sidebar-item>

            <x-includes.sidebar-item title="Pepsol Results" icon="fas fa-clipboard-check" :hasArrow="true">
                <li><a href="{{ route('leader.pepsol-results.index') }}">Results </a></li>
                {{-- <li><a href="{{ route('leader.pepsol-quiz.create') }}"> Add Quiz</a></li> --}}
            </x-includes.sidebar-item>

            <x-includes.sidebar-item title="Images" icon="fas fa-solid fa-image" :hasArrow="true">
                <li><a href="{{ route('leader.images.index') }}">Images </a></li>
                <li><a href="{{ route('leader.images.create') }}"> Add Image</a></li>
            </x-includes.sidebar-item>

            <x-includes.sidebar-item title="Contacts" icon="fas fa-clipboard-check" :hasArrow="true">
                <li><a href="{{ route('leader.contacts.index') }}">Index </a></li>
                {{-- <li><a href="{{ route('leader.contacts.show') }}"> Show</a></li> --}}
            </x-includes.sidebar-item>


            <x-includes.sidebar-item title="Slider" icon="fas fa-solid fa-sliders" :hasArrow="true">
                <li><a href="{{ route('leader.sliders.index') }}">Sliders </a></li>
                <li><a href="{{ route('leader.sliders.create') }}"> Add Slider</a></li>
            </x-includes.sidebar-item>
        @endif


    </ul>
</nav>
