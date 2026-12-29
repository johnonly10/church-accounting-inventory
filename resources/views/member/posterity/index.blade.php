@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Children" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],

            ['label' => 'Children'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'children'])

            <div class="mp-main">

                @if ($registrations->isNotEmpty())
                    <section class="pp-card" aria-labelledby="registrations-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="registrations-title">Registrations</h2>
                        </div>
                        <ul class="mp-list">
                            @foreach ($registrations as $registration)
                                <li>
                                    <div class="mp-list__copy">
                                        <strong>{{ $registration->participant->name }}, {{ $registration->event->name }}</strong>
                                        <span>{{ $registration->event->schedule() }}<br>{{ $registration->event->location }}</span>
                                    </div>
                                    <div class="mp-list__end" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center">
                                        @if ($registration->attendance)
                                            <span @class(['pp-badge', 'pp-badge--green' => $registration->attendance->status === 'present'])>{{ $registration->attendance->statusLabel() }}</span>
                                        @else
                                            @if ($registration->consent)
                                                <span class="pp-badge pp-badge--green">Permission given</span>
                                            @else
                                                <a class="pp-btn pp-btn--primary" href="{{ route('member.posterity.consent.create', $registration) }}">Give permission</a>
                                            @endif
                                            @if ($registration->event->starts_at->isFuture())
                                                <form action="{{ route('member.posterity.destroy', $registration) }}" method="POST"
                                                    data-confirm="Cancel this registration?" data-confirm-text="You can register your child again while places are left." data-confirm-button="Yes, cancel it" data-confirm-danger>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="pp-btn pp-btn--outline" aria-label="Cancel the registration of {{ $registration->participant->name }} for {{ $registration->event->name }}">Cancel</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <section class="pp-card" aria-labelledby="events-title">
                    <div class="mp-head">
                        <h2 class="pp-section-title" id="events-title">Events for children</h2>
                    </div>
                    @if ($events->isEmpty())
                        <p>There are no events open for registration right now.</p>
                    @else
                        <ul class="mp-list">
                            @foreach ($events as $event)
                                <li>
                                    <div class="mp-list__copy">
                                        <strong>{{ $event->name }}</strong>
                                        <span>{{ $event->schedule() }}<br>{{ $event->location }}. {{ $event->ageLabel() }}{{ $event->placesLeft() !== null ? '. ' . $event->placesLeft() . ' ' . Str::plural('place', $event->placesLeft()) . ' left' : '' }}</span>
                                    </div>
                                    <div class="mp-list__end">
                                        @if ($event->closedReason())
                                            <span class="pp-badge pp-badge--grey">Full</span>
                                        @else
                                            <a class="pp-btn pp-btn--primary" href="{{ route('member.posterity.register', $event) }}" aria-label="Register a child for {{ $event->name }}">Register</a>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                @if ($children->isNotEmpty())
                    <section class="pp-card" aria-labelledby="children-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="children-title">My children</h2>
                        </div>
                        <ul class="mp-list">
                            @foreach ($children as $child)
                                <li>
                                    <div class="mp-list__copy">
                                        <strong>{{ $child->name }}</strong>
                                        <span>{{ $child->age() }} years old</span>
                                    </div>
                                    <div class="mp-list__end">
                                        <a class="pp-btn pp-btn--outline" href="{{ route('member.posterity.children.edit', $child) }}" aria-label="Edit the details of {{ $child->name }}">Edit</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection
