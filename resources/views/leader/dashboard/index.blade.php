@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Leader Dashboard" active="Overview" />

        <div class="staff-dash-bar">
            <span class="staff-muted">{{ now('Asia/Manila')->format('l, F j, Y') }}</span>
            <div>
                <a href="{{ route('leader.events.create') }}" class="staff-btn staff-btn--plain"><i class="fas fa-plus"></i> Add Event</a>
                <a href="{{ route('leader.pepsol-quiz.create') }}" class="staff-btn staff-btn--plain"><i class="fas fa-plus"></i> Add Quiz</a>
                <a href="{{ route('leader.pepsol.create') }}" class="staff-btn staff-btn--primary"><i class="fas fa-plus"></i> Add Pepsol</a>
            </div>
        </div>

        <div class="staff-stats staff-stats--five">
            <div class="staff-stat"><span>Lessons</span><strong>{{ number_format($lessonCount) }}</strong></div>
            <div class="staff-stat"><span>Published quizzes</span><strong>{{ number_format($quizCount) }}</strong></div>
            <div class="staff-stat"><span>Members learning</span><strong>{{ number_format($memberCount) }}</strong></div>
            <div class="staff-stat"><span>Quizzes passed</span><strong>{{ $passRate === null ? 'None taken yet' : $passRate . '% of ' . number_format($taken) }}</strong></div>
            <div class="staff-stat"><span>Upcoming events</span><strong>{{ number_format($upcomingCount) }}</strong></div>
        </div>

        <div class="staff-columns staff-columns--main mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="Member activity" subTitle="Last six months" />
                <div class="white_card_body">
                    @if (array_sum($trend['lessons']) + array_sum($trend['quizzes']) === 0)
                        <p class="staff-empty">No lessons were finished and no quizzes were taken in this time.</p>
                    @else
                        <div id="leader-trend" data-trend="{{ json_encode($trend) }}" role="img"
                            aria-label="Lessons finished and quizzes taken by month. The same numbers are in the table below."></div>

                        <details class="mt-2">
                            <summary class="staff-muted">Show as a table</summary>
                            <table class="table mt-2">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="staff-amount">Lessons finished</th>
                                        <th class="staff-amount">Quizzes taken</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($trend['labels'] as $i => $label)
                                        <tr>
                                            <td>{{ $label }}</td>
                                            <td class="staff-amount">{{ $trend['lessons'][$i] }}</td>
                                            <td class="staff-amount">{{ $trend['quizzes'][$i] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </details>
                    @endif
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Waiting for you" subTitle="" />
                <div class="white_card_body">
                    @forelse ($todo as $item)
                        <a href="{{ $item['url'] }}" class="staff-todo">
                            <span><strong>{{ number_format($item['count']) }}</strong>
                                {{ $item['count'] === 1 ? $item['one'] : $item['many'] }}</span>
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    @empty
                        <p class="staff-empty">Everything is up to date.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="staff-columns mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="Upcoming events" subTitle="" />
                <div class="white_card_body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Event</th>
                                <th>Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingEvents as $event)
                                <tr>
                                    <td class="text-nowrap">{{ $event->start_at->format('M j, Y, g:i A') }}</td>
                                    <td><a href="{{ route('leader.events.edit', $event) }}">{{ $event->name }}</a></td>
                                    <td>{{ $event->location }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="staff-empty">No upcoming events.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('leader.events.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Latest quiz results" subTitle="" />
                <div class="white_card_body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Quiz</th>
                                <th class="staff-amount">Score</th>
                                <th>Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentAttempts as $attempt)
                                <tr>
                                    <td><a href="{{ route('leader.pepsol-results.show', $attempt) }}">{{ $attempt->user->name ?? 'N/A' }}</a></td>
                                    <td>{{ $attempt->quiz->title ?? 'N/A' }}</td>
                                    <td class="staff-amount">{{ (float) $attempt->percentage }}%</td>
                                    <td><span @class(['staff-tag', 'staff-tag--good' => $attempt->passed])>{{ $attempt->passed ? 'Passed' : 'Failed' }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="staff-empty">No quizzes taken yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('leader.pepsol-results.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
                </div>
            </section>
        </div>

        @if ($finishedByName->isNotEmpty())
            <section class="white_card staff-card">
                <x-white-card-header title="Lessons finished by topic name" subTitle="All time" />
                <div class="white_card_body">
                    <ul class="staff-bars">
                        @foreach ($finishedByName as $row)
                            <li>
                                <div><span>{{ $row->label }}</span><strong>{{ number_format($row->total) }}</strong></div>
                                <span class="staff-bars__track"><i style="width: {{ round($row->total / $finishedByName->max('total') * 100, 1) }}%"></i></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        <x-sweet-alert entity="Dashboard" />
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/dashboard/leader.js') }}?v={{ @filemtime(public_path('js/dashboard/leader.js')) }}" defer></script>
@endpush
