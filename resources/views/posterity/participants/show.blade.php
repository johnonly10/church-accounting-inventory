@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$participant->name" active="Child" home="Children" :home-route="route('posterity.participants.index')" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <dl class="staff-details">
                    @foreach ([
                        'Birthdate' => $participant->birthdate->format('F j, Y') . ' (' . $participant->age() . ' years old)',
                        'Parent or guardian' => $participant->guardian->name,
                        'Email' => $participant->guardian->email,
                        'Emergency contact' => $participant->emergency_contact,
                        'Emergency number' => $participant->emergency_number,
                    ] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                <h2 class="staff-section-title mt-4">Medical notes</h2>
                <p class="staff-message">{{ $participant->medical_notes ?? 'None' }}</p>

                @if ($participant->registrations->isNotEmpty())
                    <h2 class="staff-section-title mt-4">Events</h2>
                    <ul class="mb-0">
                        @foreach ($participant->registrations as $registration)
                            <li><a href="{{ route('posterity.events.show', $registration->event) }}">{{ $registration->event->name }}</a>,
                                {{ $registration->event->starts_at->format('F j, Y') }}:
                                {{ $registration->status === 'cancelled' ? 'cancelled' : strtolower($registration->attendance?->statusLabel() ?? 'registered') }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Child" />
    </div>
@endsection
