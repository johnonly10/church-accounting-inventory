@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="My Account" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'My Account']]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => $tab])

            <div class="mp-main">
                @if (session('success'))
                    <div class="pp-note pp-note--green" role="status">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if ($tab === 'overview')
                    @php
                        $openMinistries = $canApply && !$user->ministry_id ? $joinable->filter(fn($item) => !$item->opening->closedReason()) : collect();
                    @endphp
                    @if ($openMinistries->isNotEmpty())
                        <div class="pp-note mp-continue">
                            <div>
                                <strong>Serve in a ministry</strong>
                                <p>Open for applications: {{ $openMinistries->pluck('ministry.name')->join(', ', ' and ') }}</p>
                            </div>
                            <a class="pp-btn pp-btn--primary" href="{{ route('member.profiles.index', ['tab' => 'ministry']) }}">Apply</a>
                        </div>
                    @endif

                    @if ($unfinished)
                        <div class="pp-note pp-note--amber mp-continue">
                            <div>
                                <strong>You have an unfinished quiz</strong>
                                <p>{{ $unfinished->quiz->title }}</p>
                            </div>
                            <a class="pp-btn pp-btn--primary"
                                href="{{ route('pepsol.quiz.take', ['pepsolName' => $unfinished->lesson->name, 'lesson' => $unfinished->lesson, 'quiz' => $unfinished->quiz, 'attempt' => $unfinished->unfinished]) }}">Continue
                                quiz</a>
                        </div>
                    @endif

                    <section class="pp-card" aria-labelledby="progress-title">
                        <h2 class="pp-section-title" id="progress-title">My progress</h2>
                        @php $percent = $lessonTotal ? round($lessonsDone / $lessonTotal * 100) : 0; @endphp
                        <div class="mp-progress">
                            <div class="mp-progress__row">
                                <span>{{ $lessonsDone }} of {{ $lessonTotal }} lessons completed</span>
                                <strong>{{ $percent }}%</strong>
                            </div>
                            <div class="pp-bar" role="progressbar" aria-label="Lessons completed"
                                aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                <div style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <dl class="mp-facts mp-facts--numbers">
                            <div>
                                <dt>Quizzes taken</dt>
                                <dd>{{ $quizzes->whereNotNull('latest')->count() }}</dd>
                            </div>
                            <div>
                                <dt>Quizzes passed</dt>
                                <dd>{{ $quizzesPassed }}</dd>
                            </div>
                            <div>
                                <dt>Certificates</dt>
                                <dd>{{ $certificates->count() }}</dd>
                            </div>
                        </dl>

                        @if ($nextLesson)
                            <div class="mp-next">
                                <div>
                                    <span>Next lesson</span>
                                    <strong>{{ $nextLesson->title }}</strong>
                                </div>
                                <a class="pp-btn pp-btn--primary"
                                    href="{{ route('pepsol.details', ['pepsolName' => $nextLesson->name, 'lesson' => $nextLesson]) }}">{{ $lessonsDone ? 'Keep learning' : 'Start learning' }}</a>
                            </div>
                        @endif
                    </section>

                    <section class="pp-card" aria-labelledby="details-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="details-title">My details</h2>
                            <a class="pp-btn pp-btn--outline" href="{{ route('member.profiles.edit', $user->id) }}">Edit
                                profile</a>
                        </div>
                        <dl class="mp-facts">
                            @foreach (['Department' => $user->department, 'Leader' => $user->leader, 'Ministry' => $user->ministry, 'PEPSOL type' => $user->pepsolType] as $label => $item)
                                <div>
                                    <dt>{{ $label }}</dt>
                                    <dd @class(['is-empty' => !$item])>{{ $item->name ?? 'Not set' }}</dd>
                                </div>
                            @endforeach
                            <div>
                                <dt>Member since</dt>
                                <dd>{{ $user->created_at?->timezone('Asia/Manila')->format('F j, Y') }}</dd>
                            </div>
                        </dl>
                    </section>
                @elseif ($tab === 'lessons')
                    <section class="pp-card" aria-labelledby="lessons-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="lessons-title">Completed lessons</h2>
                            @if ($completedLessons->count() > 5)
                                <input type="search" class="pp-field mp-search" id="lessonSearch"
                                    placeholder="Search lessons" aria-label="Search completed lessons">
                            @endif
                        </div>

                        @if ($completedLessons->isEmpty())
                            <div class="pp-empty">
                                <i class="fas fa-book-open" aria-hidden="true"></i>
                                <h2>No completed lessons yet</h2>
                                <p>Open a lesson and mark it as completed. It will be listed here.</p>
                                <a href="{{ route('pepsol.index') }}" class="pp-btn pp-btn--primary">Browse lessons</a>
                            </div>
                        @else
                            <ul class="mp-list" id="lessonList">
                                @foreach ($completedLessons as $lesson)
                                    <li>
                                        <div class="mp-list__copy">
                                            @if ($lesson->name && $lesson->isPublished())
                                                <a
                                                    href="{{ route('pepsol.details', ['pepsolName' => $lesson->name, 'lesson' => $lesson]) }}">{{ $lesson->title }}</a>
                                            @else
                                                <strong>{{ $lesson->title }}</strong>
                                            @endif
                                            <span>{{ collect([$lesson->name?->name, $lesson->topic?->name])->filter()->join(', ') }}</span>
                                        </div>
                                        @if ($lesson->pivot->completed_at)
                                            <span
                                                class="mp-list__date">{{ \Carbon\Carbon::parse($lesson->pivot->completed_at)->timezone('Asia/Manila')->format('M j, Y') }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <p class="mp-none" id="lessonNone" role="status" hidden>No lessons match your search.</p>
                        @endif
                    </section>
                @elseif ($tab === 'quizzes')
                    <section class="pp-card" aria-labelledby="quizzes-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="quizzes-title">My quizzes</h2>
                        </div>

                        @if ($quizzes->isEmpty())
                            <div class="pp-empty">
                                <i class="fas fa-circle-question" aria-hidden="true"></i>
                                <h2>No quizzes taken yet</h2>
                                <p>Lessons with a quiz show it at the end of the lesson.</p>
                                <a href="{{ route('pepsol.index') }}" class="pp-btn pp-btn--primary">Browse lessons</a>
                            </div>
                        @else
                            <ul class="mp-list">
                                @foreach ($quizzes as $row)
                                    @php $address = ['pepsolName' => $row->lesson->name, 'lesson' => $row->lesson, 'quiz' => $row->quiz]; @endphp
                                    <li>
                                        <div class="mp-list__copy">
                                            @if ($row->open)
                                                <a href="{{ route('pepsol.quiz.show', $address) }}">{{ $row->quiz->title }}</a>
                                            @else
                                                <strong>{{ $row->quiz->title }}</strong>
                                            @endif
                                            <span>{{ $row->lesson->title }}, {{ $row->attempts }}
                                                {{ Str::plural('attempt', $row->attempts) }}</span>
                                        </div>
                                        <div class="mp-list__end">
                                            @if ($row->latest)
                                                <span
                                                    class="pp-badge {{ $row->passed ? 'pp-badge--green' : 'pp-badge--red' }}">{{ $row->passed ? 'Passed' : 'Not passed' }},
                                                    best {{ (float) $row->best }}%</span>
                                            @endif
                                            @if ($row->unfinished && $row->open)
                                                <a class="pp-btn pp-btn--primary"
                                                    href="{{ route('pepsol.quiz.take', $address + ['attempt' => $row->unfinished]) }}">Continue</a>
                                            @elseif ($row->latest)
                                                <a class="pp-btn pp-btn--outline"
                                                    href="{{ route('pepsol.quiz.result', $address + ['attempt' => $row->latest]) }}">See
                                                    result</a>
                                            @else
                                                <span class="pp-badge pp-badge--grey">Not submitted</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @elseif ($tab === 'certificates')
                    @include('member.profile.partials.certificates')
                @elseif ($tab === 'events')
                    @include('member.profile.partials.events')
                @elseif ($tab === 'ministry')
                    @include('member.profile.partials.ministry')
                @else
                    <section class="pp-card" aria-labelledby="password-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="password-title">Change password</h2>
                        </div>

                        <form action="{{ route('member.password.update') }}" method="POST" class="mp-form mp-form--narrow">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="username" value="{{ $user->email }}" autocomplete="username">

                            @foreach (['current_password' => ['Current password', 'current-password'], 'password' => ['New password', 'new-password'], 'password_confirmation' => ['Repeat the new password', 'new-password']] as $field => [$label, $autocomplete])
                                <div class="mp-field">
                                    <label for="{{ $field }}">{{ $label }}</label>
                                    <input type="password" class="pp-field" id="{{ $field }}" name="{{ $field }}"
                                        autocomplete="{{ $autocomplete }}" required
                                        @if ($autocomplete === 'new-password') minlength="8" @endif
                                        @error($field, 'password') aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                    @error($field, 'password')
                                        <p class="mp-error" id="{{ $field }}-error">{{ $message }}</p>
                                    @enderror
                                    @if ($field === 'password')
                                        <p class="mp-hint">Use at least 8 characters.</p>
                                    @endif
                                </div>
                            @endforeach

                            <label class="mp-check"><input type="checkbox" id="showPasswords"> Show passwords</label>

                            <div class="pp-actions">
                                <button type="submit" class="pp-btn pp-btn--primary">Change password</button>
                            </div>
                        </form>

                        <p class="mp-hint mp-hint--end">Did you join with Google, or forget your password? Sign out, then
                            choose "Forgot password" on the sign-in page to set a new one.</p>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const search = document.getElementById('lessonSearch');
            if (search) {
                const rows = document.querySelectorAll('#lessonList li');
                search.addEventListener('input', function() {
                    const text = search.value.trim().toLowerCase();
                    let found = 0;
                    rows.forEach(function(row) {
                        row.hidden = !row.textContent.toLowerCase().includes(text);
                        if (!row.hidden) found++;
                    });
                    document.getElementById('lessonNone').hidden = found > 0;
                });
            }

            const show = document.getElementById('showPasswords');
            if (show) {
                show.addEventListener('change', function() {
                    ['current_password', 'password', 'password_confirmation'].forEach(function(id) {
                        document.getElementById(id).type = show.checked ? 'text' : 'password';
                    });
                });
            }
        })();
    </script>
@endpush
