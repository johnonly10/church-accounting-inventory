@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="'Details of ' . $event->name" active="Edit Details" home="Event Details" :home-route="route($area . '.event-details.index')" />

        <div class="white_card mb_30">
            <x-white-card-header :title="$event->name" :subTitle="$event->schedule() . ', ' . $event->location" />

            <div class="white_card_body">
                <div class="card-body pt-4">
                    <form action="{{ route($area . '.event-details.update', $event) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('leader.events.partials.details', ['event' => $event])

                        <p>
                            <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener">See the event page</a>
                        </p>

                        <x-buttons.form-action primaryTitle="Save Details" :cancel-route="route($area . '.event-details.index')" />
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
