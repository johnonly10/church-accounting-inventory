{{-- The events the member joined, by year. Needs $joinedEvents, $eventYears and $eventYear. --}}
<section class="pp-card" aria-labelledby="events-title">
    <div class="mp-head">
        <h2 class="pp-section-title" id="events-title">My events</h2>

        @if ($eventYears->isNotEmpty())
            <form action="{{ route('member.profiles.index') }}" method="GET" class="mp-filter">
                <input type="hidden" name="tab" value="events">
                <label for="eventYear">Year</label>
                <select class="pp-field" id="eventYear" name="year" onchange="this.form.submit()">
                    <option value="">All years ({{ $eventYears->sum() }})</option>
                    @foreach ($eventYears as $year => $count)
                        <option value="{{ $year }}" @selected($year === $eventYear)>{{ $year }} ({{ $count }})</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="pp-btn pp-btn--outline">Show</button></noscript>
            </form>
        @endif
    </div>

    @if ($joinedEvents->isEmpty())
        <div class="pp-empty">
            <i class="fas fa-users" aria-hidden="true"></i>
            <h2>No events yet</h2>
            <p>Open an event and join it. It will be listed here.</p>
            <a href="{{ route('events.index') }}" class="pp-btn pp-btn--primary">See events</a>
        </div>
    @else
        <ul class="mp-list">
            @foreach ($joinedEvents as $event)
                <li>
                    <div class="mp-list__copy">
                        @if ($event->trashed())
                            <strong>{{ $event->name }}</strong>
                        @else
                            <a href="{{ route('events.show', $event->slug) }}">{{ $event->name }}</a>
                        @endif
                        <span>{{ $event->schedule() }}<br>{{ $event->location }}</span>
                    </div>
                    <div class="mp-list__end">
                        @if ($event->ends_at->isPast())
                            <span class="pp-badge pp-badge--grey">Ended</span>
                        @elseif ($event->trashed())
                            <span class="pp-badge pp-badge--grey">No longer listed</span>
                        @elseif ($event->start_at->isPast())
                            <span class="pp-badge pp-badge--green">Happening now</span>
                        @else
                            <span class="pp-badge">Upcoming</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
