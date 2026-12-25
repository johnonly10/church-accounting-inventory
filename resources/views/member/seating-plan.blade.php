@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol seating-page">
        <x-hero-section title="Seating Plan" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],
            ['label' => 'Ministry', 'url' => route('member.profiles.index', ['tab' => 'ministry'])],
            ['label' => 'Seating Plan'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'ministry'])

            <div class="mp-main">
                <section class="pp-card" aria-labelledby="plan-title">
                    <h2 class="pp-section-title" id="plan-title">{{ $plan->name }}</h2>
                    <p style="margin-top: 8px">
                        {{ $plan->schedule() }}
                        @if ($plan->event)
                            <br>{{ $plan->event->name }}, {{ $plan->event->location }}
                        @endif
                    </p>
                    <p style="margin: 12px 0 20px">Tap a chair when someone sits there. Tap it again when it is free.</p>

                    @include('ushering.seating-plans.partials.live')

                    @if ($plan->notes)
                        <p style="margin-top: 20px; white-space: pre-line"><strong>Notes</strong><br>{{ $plan->notes }}</p>
                    @endif
                </section>

                @if ($plan->facilitators->isNotEmpty())
                    <section class="pp-card" aria-labelledby="team-title">
                        <div class="mp-head">
                            <h2 class="pp-section-title" id="team-title">Facilitators</h2>
                        </div>
                        <ul class="mp-list">
                            @foreach ($plan->facilitators as $facilitator)
                                <li>
                                    <div class="mp-list__copy">
                                        <strong>{{ $facilitator->user->name }}</strong>
                                        <span>{{ $facilitator->duty }}</span>
                                    </div>
                                    <span class="mp-list__date">{{ $facilitator->timeLabel() }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection

@include('ushering.seating-plans.partials.assets')
