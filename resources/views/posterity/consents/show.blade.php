@extends('layouts.posterity')

@php
    $registration = $consent->registration;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="'Consent for ' . $registration->participant->name" active="Consent" :home="$registration->event->name" :home-route="route('posterity.events.show', $registration->event)" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <p class="staff-message">{{ $consent->statement }}</p>
                <dl class="staff-details mt-4">
                    @foreach ([
                        'Signed by' => $consent->signed_name . ' (' . $consent->relationship . ')',
                        'Account' => $registration->participant->guardian->email,
                        'Signed on' => $consent->signed_at->format('F j, Y, g:i A'),
                    ] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <x-sweet-alert entity="Consent" />
    </div>
@endsection
