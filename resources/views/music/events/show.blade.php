@extends('layouts.music')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$event->name" active="Music Event" home="Events and Lineups" :home-route="route('music.events.index')" />

        <div class="white_card staff-card mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar mb-0">
                    <p>
                        <strong>{{ $event->schedule() }}</strong>
                        @if ($event->location)
                            <br>{{ $event->location }}
                        @endif
                        @if ($event->event)
                            <br>Church event: {{ $event->event->name }}
                        @endif
                    </p>
                    <div>
                        <a href="{{ route('music.events.edit', $event) }}" class="staff-btn staff-btn--primary"><i class="fas fa-pen"></i> Edit</a>
                    </div>
                </div>
                @if ($event->notes)
                    <p class="staff-message mt-3">{{ $event->notes }}</p>
                @endif
            </div>
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Lineup" subTitle="Songs in the order they are played. The dance ministry sees the same list." />
            <div class="white_card_body">
                <form action="{{ route('music.lineups.update', $event) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('music.events.partials.songs')
                    <div class="staff-form-actions">
                        <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Save lineup</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Practices" subTitle="The people who are assigned see these in their account." />
            <div class="white_card_body">
                @forelse ($event->practices as $practice)
                    <a class="staff-todo" href="{{ route('music.practices.show', $practice) }}">
                        <span><strong>{{ $practice->schedule() }}</strong><br>{{ $practice->location }}</span>
                    </a>
                @empty
                    <p>No practices yet.</p>
                @endforelse
                <div class="staff-form-actions">
                    <a href="{{ route('music.practices.create', ['event' => $event->id]) }}" class="staff-btn staff-btn--plain"><i class="fas fa-plus"></i> Add practice</a>
                </div>
            </div>
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="People" subTitle="Each person gets an email." />
            <div class="white_card_body">
                @if ($event->assignments->isNotEmpty())
                    <div class="ministry-table">
                        <table class="table">
                            <thead>
                                <tr><th>Name</th><th>Part</th><th class="staff-actions">Actions</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($event->assignments as $assignment)
                                    <tr data-label="{{ $assignment->user->name }}, {{ $assignment->part }}">
                                        <td>{{ $assignment->user->name }}</td>
                                        <td>{{ $assignment->part }}</td>
                                        <x-staff.row-actions :delete="route('music.assignments.destroy', $assignment)" />
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <form action="{{ route('music.assignments.store', $event) }}" method="POST">
                    @csrf
                    <div class="staff-form-grid">
                        <x-staff.field name="user_id" label="Person" :options="$people" required />
                        <x-staff.field name="part" label="Part" list="parts" placeholder="Pianist" maxlength="100" required />
                    </div>
                    @if ($busy->isNotEmpty())
                        <p class="staff-hint mt-2 mb-0">Not available at this time: {{ $busy->join('; ') }}.</p>
                    @endif
                    <datalist id="parts">
                        @foreach ($parts as $part)
                            <option value="{{ $part }}"></option>
                        @endforeach
                    </datalist>
                    <div class="staff-form-actions">
                        <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-plus"></i> Assign</button>
                    </div>
                </form>

                @if ($event->danceAssignments->isNotEmpty())
                    <h2 class="staff-section-title mt-4">Dancers</h2>
                    <p class="mb-0">{{ $event->danceAssignments->pluck('user.name')->unique()->join(', ', ' and ') }}</p>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection

@include('includes.ministry.assets')
