{{-- What the member does for a ministry, and joining one. --}}
@php
    $open = $canApply ? $joinable->filter(fn($item) => !$item->opening->closedReason()) : collect();
    $declined = $application?->status === 'declined';
@endphp

@if (session('error'))
    <div class="pp-note pp-note--amber" role="alert">{{ session('error') }}</div>
@endif

@if ($practices->isNotEmpty())
    <section class="pp-card" aria-labelledby="practices-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="practices-title">Practices</h2>
        </div>
        <ul class="mp-list">
            @foreach ($practices as [$ministryName, $practice])
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $practice->title() }}</strong>
                        <span>{{ $practice->schedule() }}<br>{{ $practice->location }}{!! $practice->notes ? '<br>' . nl2br(e($practice->notes)) : '' !!}</span>
                    </div>
                    <div class="mp-list__end"><span class="pp-badge">{{ $ministryName }}</span></div>
                </li>
            @endforeach
        </ul>
    </section>
@endif

@if ($tasks->isNotEmpty())
    <section class="pp-card" aria-labelledby="tasks-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="tasks-title">Your tasks</h2>
        </div>
        <ul class="mp-list">
            @foreach ($tasks as [$ministryName, $task])
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $task->title }}</strong>
                        <span>{{ $task->due_at ? 'Finish before ' . $task->due_at->format('F j, Y, g:i A') . ($task->isLate() ? ' (late)' : '') : 'No last day' }}{{ $task->location ? ', ' . $task->location : '' }}{!! $task->description ? '<br>' . nl2br(e($task->description)) : '' !!}</span>
                    </div>
                    <div class="mp-list__end">
                        <form action="{{ route('member.ministry-tasks.update', [$ministryName, $task->id]) }}" method="POST" style="display: flex; flex-wrap: wrap; gap: 8px">
                            @csrf
                            @method('PUT')
                            @if ($task->status === 'open')
                                <button type="submit" name="status" value="in_progress" class="pp-btn pp-btn--outline" aria-label="Start {{ $task->title }}">Start</button>
                            @endif
                            <button type="submit" name="status" value="done" class="pp-btn pp-btn--primary" aria-label="{{ $task->title }} is done">Done</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endif

@if ($duties->isNotEmpty())
    <section class="pp-card" aria-labelledby="duties-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="duties-title">Ushering schedule</h2>
        </div>
        <ul class="mp-list">
            @foreach ($duties as $duty)
                <li>
                    <div class="mp-list__copy">
                        <a href="{{ route('member.seating-plans.show', $duty->plan) }}">{{ $duty->plan->event?->name ?? $duty->plan->name }}</a>
                        <span>{{ $duty->plan->schedule() }}{!! $duty->plan->event ? '<br>' . e($duty->plan->event->location) : '' !!}</span>
                    </div>
                    <div class="mp-list__end">
                        <span class="pp-badge">{{ $duty->duty ? $duty->duty . ', ' : '' }}{{ $duty->timeLabel() }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endif

@if ($seatingPlans->isNotEmpty())
    <section class="pp-card" aria-labelledby="plans-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="plans-title">Seating plans</h2>
        </div>
        <ul class="mp-list">
            @foreach ($seatingPlans as $plan)
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $plan->name }}</strong>
                        <span>{{ $plan->schedule() }}{{ $plan->event ? ', ' . $plan->event->name : '' }}</span>
                    </div>
                    <div class="mp-list__end">
                        <a class="pp-btn pp-btn--outline" href="{{ route('member.seating-plans.show', $plan) }}"
                            aria-label="See the seats of {{ $plan->name }}">See seats</a>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endif

@if ($joined)
    <section class="pp-card" aria-labelledby="ministry-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="ministry-title">{{ $joined->name }}</h2>
            <span class="pp-badge pp-badge--green">You are a member</span>
        </div>
        <p>You are part of this ministry. When you are assigned, you get an email with the date and time.</p>
        @if ($application?->status === 'accepted' && $application->ministry_id === $joined->id && $application->reply)
            <p style="margin-top: 12px; white-space: pre-line">{{ $application->reply }}</p>
        @endif
    </section>
@endif

@if ($application?->isActive())
    <section class="pp-card" aria-labelledby="application-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="application-title">{{ $application->ministry->name }}</h2>
            <span class="pp-badge">{{ $application->statusLabel() }}</span>
        </div>
        <p>You applied{{ $application->part ? ' as ' . strtolower($application->part) : '' }} on {{ $application->created_at->format('F j, Y') }}.
            {{ $application->interview_at ? ($application->interview_type === 'tryout' ? 'You have a tryout:' : 'You have an interview:') : 'The team will look at your application and answer here.' }}</p>

        @if ($application->interview_at)
            <dl class="mp-facts" style="margin-top: 20px">
                <div>
                    <dt>Date and time</dt>
                    <dd>{{ $application->interview_at->format('l, F j, Y, g:i A') }}</dd>
                </div>
                <div>
                    <dt>Place</dt>
                    <dd>{{ $application->interview_place }}</dd>
                </div>
                @if ($application->interviewer)
                    <div>
                        <dt>With</dt>
                        <dd>{{ $application->interviewer->name }}</dd>
                    </div>
                @endif
            </dl>
        @endif

        <form action="{{ route('member.ministry-application.destroy') }}" method="POST" class="pp-actions" style="margin-top: 24px"
            onsubmit="return confirm('Cancel your application?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="pp-btn pp-btn--outline">Cancel application</button>
        </form>
    </section>
@elseif ($declined)
    <section class="pp-card" aria-labelledby="application-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="application-title">{{ $application->ministry->name }}</h2>
            <span class="pp-badge pp-badge--grey">{{ $application->statusLabel() }}</span>
        </div>
        <p>Your application to the {{ $application->ministry->name }} was not accepted this time.</p>
        @if ($application->reply)
            <p style="margin-top: 12px; white-space: pre-line">{{ $application->reply }}</p>
        @endif
    </section>
@endif

{{-- Only shown while at least one ministry accepts applications. --}}
@if ($open->isNotEmpty())
    <section class="pp-card" aria-labelledby="join-title">
        <div class="mp-head">
            <h2 class="pp-section-title" id="join-title">{{ $joined ? 'Change ministry' : 'Join a ministry' }}</h2>
        </div>

        <ul class="mp-list">
            @foreach ($joinable as $item)
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $item->ministry->name }}</strong>
                        @if ($item->opening->closedReason())
                            <span>{{ $item->opening->closedReason() }}</span>
                        @else
                            <span>{{ $item->opening->slots }} {{ Str::plural('slot', $item->opening->slots) }} available{{ $item->opening->closes_at ? ' until ' . $item->opening->closes_at->format('F j, Y, g:i A') : '' }}.</span>
                            @if ($item->opening->message)
                                <span style="white-space: pre-line">{{ $item->opening->message }}</span>
                            @endif
                        @endif
                    </div>
                    <div class="mp-list__end">
                        <span @class(['pp-badge', 'pp-badge--green' => !$item->opening->closedReason(), 'pp-badge--grey' => $item->opening->closedReason()])>{{ $item->opening->closedReason() ? 'Closed' : 'Open' }}</span>
                    </div>
                </li>
            @endforeach
        </ul>

        @if ($user->ministry)
            <p style="margin-top: 16px">You are in the {{ $user->ministry->name }} now. If you are accepted, you move to the new ministry.</p>
        @endif

        <form action="{{ route('member.ministry-application.store') }}" method="POST" class="mp-form" style="gap: 20px; margin-top: 24px">
            @csrf
            <div class="mp-field">
                <label for="ministry_id">Ministry</label>
                <select class="pp-field" id="ministry_id" name="ministry_id" required @error('ministry_id') aria-invalid="true" @enderror>
                    <option value="">Choose a ministry</option>
                    @foreach ($open as $item)
                        <option value="{{ $item->ministry->id }}" @selected(old('ministry_id', $open->count() === 1 ? $item->ministry->id : null) == $item->ministry->id)>{{ $item->ministry->name }}</option>
                    @endforeach
                </select>
                @error('ministry_id')
                    <p class="mp-error">{{ $message }}</p>
                @enderror
            </div>
            @php
                $music = $open->first(fn($item) => $item->ministry->roletype === 'MUSIC')?->ministry->id;
            @endphp
            @if ($music)
                <div class="mp-field" id="music-part">
                    <label for="part">What do you sing or play?</label>
                    <select class="pp-field" id="part" name="part" @error('part') aria-invalid="true" @enderror>
                        <option value="">Choose one</option>
                        @foreach (\App\Models\Music\MusicAssignment::parts() as $part)
                            <option value="{{ $part }}" @selected(old('part') === $part)>{{ $part }}</option>
                        @endforeach
                    </select>
                    @error('part')
                        <p class="mp-error">{{ $message }}</p>
                    @enderror
                </div>
                <script>
                    // Only the music ministry asks for an instrument or voice.
                    (function () {
                        var ministry = document.getElementById('ministry_id');
                        var field = document.getElementById('music-part');
                        function show() {
                            var music = ministry.value === '{{ $music }}';
                            field.hidden = !music;
                            field.style.display = music ? '' : 'none';
                            document.getElementById('part').required = music;
                        }
                        ministry.addEventListener('change', show);
                        show();
                    })();
                </script>
            @endif
            @foreach ([
                'contact_number' => ['Contact number', 50, true, 'Only the team of the ministry sees this.'],
                'reason' => ['Why do you want to join?', 2000, true, null],
                'experience' => ['Experience in serving', 2000, false, 'Optional.'],
            ] as $field => [$label, $max, $required, $hint])
                <div class="mp-field">
                    <label for="{{ $field }}">{{ $label }}</label>
                    @if ($field === 'contact_number')
                        <input type="tel" class="pp-field" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $max }}"
                            autocomplete="tel" value="{{ old($field) }}" required @error($field) aria-invalid="true" @enderror>
                    @else
                        <textarea class="pp-field" id="{{ $field }}" name="{{ $field }}" rows="4" maxlength="{{ $max }}"
                            style="height: auto; padding-top: 12px; padding-bottom: 12px" @required($required)
                            @error($field) aria-invalid="true" @enderror>{{ old($field) }}</textarea>
                    @endif
                    @error($field)
                        <p class="mp-error">{{ $message }}</p>
                    @enderror
                    @if ($hint)
                        <p class="mp-hint">{{ $hint }}</p>
                    @endif
                </div>
            @endforeach
            <div class="pp-actions">
                <button type="submit" class="pp-btn pp-btn--primary">Send application</button>
            </div>
        </form>
    </section>
@elseif (!$joined && !$declined && !$application?->isActive() && collect([$practices, $tasks, $duties, $seatingPlans])->every->isEmpty())
    <section class="pp-card">
        <div class="pp-empty">
            <i class="fas fa-heart" aria-hidden="true"></i>
            <h2>Nothing here for now</h2>
            <p>Your ministry, schedule and tasks will be listed here.</p>
        </div>
    </section>
@endif
