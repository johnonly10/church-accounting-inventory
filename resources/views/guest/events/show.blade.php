@extends('layouts.guest')

@push('styles')
    @vite(['resources/css/pages/pepsol.css', 'resources/css/pages/event.css'])
@endpush

@section('content')
    @php
        $facts = array_filter([
            'When' => $event->schedule(),
            'Where' => $event->location,
            'Who can join' => $event->audience,
            'Speaker or host' => $event->speaker,
            'Fee' => (float) $event->fee ? '₱' . number_format((float) $event->fee, 2) : 'Free',
            'Join until' => $event->join_until?->format('F j, Y, g:i A'),
            'Contact' => implode(', ', array_filter([$event->contact_person, $event->contact_number])),
        ]);
        $lists = array_filter([
            'Program' => $event->program,
            'What to bring and reminders' => $event->reminders,
        ]);
    @endphp

    <div class="ewmc-pepsol">
        <x-hero-section :title="$event->name" :subtitle="$event->short_description" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Events', 'url' => route('events.index')],
            ['label' => $event->name],
        ]" />

        <div class="pp-wrap pp-body ev-layout">
            <article class="ev-main">
                <img class="ev-image" src="{{ asset($event->image_path) }}" alt="{{ $event->name }}">

                <section aria-labelledby="about-title">
                    <h2 class="pp-section-title" id="about-title">About this event</h2>
                    <p class="ev-text">{{ $event->description }}</p>
                </section>

                @foreach ($lists as $heading => $text)
                    <section aria-labelledby="list-{{ $loop->iteration }}">
                        <h2 class="pp-section-title" id="list-{{ $loop->iteration }}">{{ $heading }}</h2>
                        <ul class="ev-list">
                            @foreach (array_filter(array_map('trim', explode("\n", $text)), 'strlen') as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </article>

            <aside class="pp-card ev-side" aria-labelledby="join-title">
                <h2 class="pp-section-title" id="join-title">Event details</h2>

                <dl class="ev-facts">
                    @foreach ($facts as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                    <div>
                        <dt>Joined</dt>
                        <dd>{{ $joinedCount }} {{ Str::plural('member', $joinedCount) }}{{ $placesLeft === null ? '' : ", {$placesLeft} " . Str::plural('place', $placesLeft) . ' left' }}</dd>
                    </div>
                </dl>

                @if (session('error'))
                    <div class="pp-note pp-note--amber" role="alert">{{ session('error') }}</div>
                @elseif (session('success'))
                    <div class="pp-note" role="status">{{ session('success') }}</div>
                @endif

                @if ($joined)
                    @unless (session('success'))
                        <div class="pp-note">You joined this event.</div>
                    @endunless
                    <a class="pp-btn pp-btn--primary pp-btn--block"
                        href="{{ route('member.profiles.index', ['tab' => 'events']) }}">See my events</a>
                    @if ($event->start_at->isFuture())
                        <form action="{{ route('events.leave', $event->slug) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="pp-btn pp-btn--quiet pp-btn--block">I can no longer go</button>
                        </form>
                    @endif
                @elseif ($closedReason)
                    @if (session('error') !== $closedReason)
                        <div class="pp-note pp-note--amber">{{ $closedReason }}</div>
                    @endif
                @elseif (auth()->guest())
                    <a class="pp-btn pp-btn--primary pp-btn--block"
                        href="{{ route('events.sign-in', $event->slug) }}" rel="nofollow">Sign in to join</a>
                    <p class="ev-hint">No account yet? <a href="{{ route('register') }}">Create one</a>, then sign in.</p>
                @elseif (auth()->user()->roletype === 'MEMBER')
                    <form action="{{ route('events.join', $event->slug) }}" method="POST">
                        @csrf
                        <button type="submit" class="pp-btn pp-btn--primary pp-btn--block">Join this event</button>
                    </form>
                @else
                    <p class="ev-hint">Only member accounts can join events.</p>
                @endif
            </aside>
        </div>
    </div>
@endsection
