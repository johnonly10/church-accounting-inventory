@extends('layouts.ushering')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$plan->name" home="Seating Plans" :home-route="route('ushering.seating-plans.index')" />

        <div class="white_card staff-card seating-print mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar">
                    <p>
                        <strong>{{ number_format($plan->seatCount()) }} {{ Str::plural('seat', $plan->seatCount()) }}</strong>,
                        {{ $plan->setupLabel() }} setup.
                        <br>{{ $plan->schedule() }}.
                        @if ($plan->event)
                            <br>{{ $plan->event->name }}, {{ $plan->event->location }}.
                        @endif
                    </p>
                    <div class="seating-buttons">
                        <button type="button" class="staff-btn staff-btn--plain" data-seating-print>
                            <i class="fas fa-print"></i> Print
                        </button>
                        <a href="{{ route('ushering.seating-plans.edit', $plan) }}" class="staff-btn staff-btn--primary">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                    </div>
                </div>

                @include('ushering.seating-plans.partials.live')

                @if ($plan->facilitators->isNotEmpty())
                    <h2 class="staff-section-title mt-4 mb-2">Facilitators</h2>
                    <div class="seating-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Duty</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($plan->facilitators as $facilitator)
                                    <tr>
                                        <td>{{ $facilitator->user->name }}</td>
                                        <td>{{ $facilitator->duty ?? 'Not set' }}</td>
                                        <td class="text-nowrap">{{ $facilitator->timeLabel() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if ($plan->notes)
                    <h2 class="staff-section-title mt-4">Notes</h2>
                    <p class="staff-message">{{ $plan->notes }}</p>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Seating Plan" />
    </div>
@endsection

@include('ushering.seating-plans.partials.assets')
