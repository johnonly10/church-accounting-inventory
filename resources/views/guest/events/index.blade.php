@extends('layouts.guest')

@push('styles')
    @vite(['resources/css/pages/pepsol.css', 'resources/css/pages/event.css'])
@endpush

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Events" subtitle="Find a place to worship, connect, and grow with our church family."
            :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Events']]" />

        <div class="pp-wrap pp-body ev-sections">
            <section aria-labelledby="upcoming-title">
                <h2 class="pp-section-title" id="upcoming-title">Upcoming events</h2>

                @if ($upcoming->isEmpty())
                    <div class="pp-empty">
                        <i class="fas fa-users" aria-hidden="true"></i>
                        <h2>No upcoming events</h2>
                        <p>New events will be listed here. Please check again soon.</p>
                    </div>
                @else
                    @include('guest.events.partials.cards', ['events' => $upcoming])
                @endif
            </section>

            @if ($past->isNotEmpty())
                <section aria-labelledby="past-title" id="past">
                    <h2 class="pp-section-title" id="past-title">Past events</h2>
                    @include('guest.events.partials.cards', ['events' => $past])

                    @if ($past->hasPages())
                        <nav class="ev-pages" aria-label="Pages of past events">
                            @if ($past->previousPageUrl())
                                <a class="pp-btn pp-btn--outline" rel="prev" href="{{ $past->previousPageUrl() }}">Newer</a>
                            @endif
                            <span>Page {{ $past->currentPage() }} of {{ $past->lastPage() }}</span>
                            @if ($past->nextPageUrl())
                                <a class="pp-btn pp-btn--outline" rel="next" href="{{ $past->nextPageUrl() }}">Older</a>
                            @endif
                        </nav>
                    @endif
                </section>
            @endif
        </div>
    </div>
@endsection
