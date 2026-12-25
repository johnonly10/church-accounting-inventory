@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pastor Dashboard" active="Overview" />

        <section class="white_card staff-card mb_20">
            <div class="white_card_body">
                <div class="staff-profile-head">
                    <img src="{{ $user->photoUrl() ?? asset('storage/Profile/default.jpg') }}" alt="{{ $user->name }}'s profile picture">
                    <div>
                        <h2>{{ $user->name }}</h2>
                        <span class="staff-tag staff-tag--primary">Pastor</span>
                        <p class="staff-muted mb-0 mt-2">
                            {{ collect([$user->email, $user->position?->name, $user->ministry?->name])->filter()->join(' · ') }}
                        </p>
                    </div>
                    <a href="{{ route('profile.edit', $user->id) }}" class="staff-btn staff-btn--plain">
                        <i class="fas fa-pen"></i> Edit Profile
                    </a>
                </div>
            </div>
        </section>

        <div class="staff-dash-bar">
            <span class="staff-muted">{{ now('Asia/Manila')->format('l, F j, Y') }}</span>
            <div>
                <a href="{{ route('pastor.users.index') }}" class="staff-btn staff-btn--plain"><i class="fas fa-users"></i> Manage Users</a>
                <a href="{{ route('pastor.users.create') }}" class="staff-btn staff-btn--primary"><i class="fas fa-plus"></i> Add User</a>
            </div>
        </div>

        <div class="staff-stats staff-stats--six">
            <div class="staff-stat"><span>Users</span><strong>{{ number_format($userTotal) }}</strong></div>
            <div class="staff-stat"><span>Revenue this year</span><strong>₱{{ number_format($finance['currentRevenue'], 2) }}</strong></div>
            <div class="staff-stat"><span>Expenses this year</span><strong>₱{{ number_format($finance['currentExpenses'], 2) }}</strong></div>
            <div class="staff-stat"><span>Savings this year</span>
                <strong @class(['staff-negative' => $finance['savings'] < 0])>{{ $finance['savings'] < 0 ? '-' : '' }}₱{{ number_format(abs($finance['savings']), 2) }}</strong>
            </div>
            <div class="staff-stat"><span>Members learning</span><strong>{{ number_format($learning['memberCount']) }}</strong></div>
            <div class="staff-stat"><span>Upcoming events</span><strong>{{ number_format($learning['upcomingCount']) }}</strong></div>
        </div>

        <section class="white_card staff-card mb_20">
            <x-white-card-header title="Revenue and expenses" subTitle="This year, by month" />
            <div class="white_card_body">
                <x-dashboard.chart id="finance-trend" :data="$finance['trend']" label="Revenue and expenses by month" money
                    :columns="['revenue' => 'Revenue', 'expenses' => 'Expenses']" />
            </div>
        </section>

        <div class="staff-columns mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="New users" subTitle="Last six months" />
                <div class="white_card_body">
                    @if (array_sum($newUsers['users']) === 0)
                        <p class="staff-empty">No accounts were added in this time.</p>
                    @else
                        <x-dashboard.chart id="pastor-users" :data="$newUsers" label="Accounts added by month" short
                            :columns="['users' => 'New users']" />
                    @endif
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Member activity" subTitle="Last six months" />
                <div class="white_card_body">
                    @if (array_sum($learning['trend']['lessons']) + array_sum($learning['trend']['quizzes']) === 0)
                        <p class="staff-empty">No lessons were finished and no quizzes were taken in this time.</p>
                    @else
                        <x-dashboard.chart id="leader-trend" :data="$learning['trend']" label="Lessons finished and quizzes taken by month" short
                            :columns="['lessons' => 'Lessons finished', 'quizzes' => 'Quizzes taken']" />
                    @endif
                </div>
            </section>
        </div>

        <div class="staff-columns mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="Users by role" subTitle="" />
                <div class="white_card_body">
                    <ul class="staff-bars">
                        @foreach ($usersByRole as $role => $row)
                            <li>
                                <div>
                                    <a href="{{ route('pastor.users.index', ['roletype' => $role]) }}">{{ $row['label'] }}</a>
                                    <strong>{{ number_format($row['total']) }}</strong>
                                </div>
                                <span class="staff-bars__track">
                                    @if ($row['total'])
                                        <i style="width: {{ round($row['total'] / $usersByRole->max('total') * 100, 1) }}%"></i>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Users by ministry" subTitle="" />
                <div class="white_card_body">
                    <ul class="staff-bars">
                        @foreach ($usersByMinistry as $row)
                            <li>
                                <div><span>{{ $row['label'] }}</span><strong>{{ number_format($row['total']) }}</strong></div>
                                <span class="staff-bars__track"><i style="width: {{ round($row['total'] / $usersByMinistry->max('total') * 100, 1) }}%"></i></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>

        <section class="white_card staff-card">
            <x-white-card-header title="Latest users" subTitle="" />
            <div class="white_card_body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestUsers as $latest)
                            <tr>
                                <td><a href="{{ route('pastor.users.edit', $latest) }}">{{ $latest->name }}</a></td>
                                <td><span class="staff-tag">{{ \App\Models\User::getRoleOptions()[$latest->roletype] }}</span></td>
                                <td>{{ $latest->created_at?->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('pastor.users.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
            </div>
        </section>

        <x-sweet-alert entity="Dashboard" />
    </div>
@endsection

@push('scripts')
    @foreach (['finance', 'leader', 'pastor'] as $script)
        <script src="{{ asset("js/dashboard/{$script}.js") }}?v={{ @filemtime(public_path("js/dashboard/{$script}.js")) }}" defer></script>
    @endforeach
@endpush
