@extends('layouts.dance')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$event->name" active="Dancers" home="Events and Dancers" :home-route="route('dance.assignments.index')" />

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Event" subTitle="From the music ministry. They choose the time and the songs." />
            <div class="white_card_body">
                <p><strong>{{ $event->schedule() }}</strong>{{ $event->location ? ', ' . $event->location : '' }}</p>
                @if ($event->lineup->isEmpty())
                    <p class="mb-0">No songs in the lineup yet.</p>
                @else
                    <ol class="list-unstyled mb-0">
                        @foreach ($event->lineup as $item)
                            <li>{{ $item->position }}.
                                @if ($item->song->link)
                                    <a href="{{ $item->song->link }}" target="_blank" rel="noopener noreferrer">{{ $item->label() }}</a>
                                @else
                                    {{ $item->label() }}
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Dancers" subTitle="Each person gets an email." />
            <div class="white_card_body">
                @if ($event->danceAssignments->isNotEmpty())
                    <div class="ministry-table">
                        <table class="table">
                            <thead>
                                <tr><th>Name</th><th>Song</th><th>Choreography</th><th class="staff-actions">Actions</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($event->danceAssignments as $assignment)
                                    <tr data-label="{{ $assignment->user->name }}">
                                        <td>{{ $assignment->user->name }}</td>
                                        <td>{{ $assignment->lineup?->song->title ?? 'The whole event' }}</td>
                                        <td>
                                            @if ($assignment->choreography?->video_link)
                                                <a href="{{ $assignment->choreography->video_link }}" target="_blank" rel="noopener noreferrer">{{ $assignment->choreography->name }}</a>
                                            @else
                                                {{ $assignment->choreography?->name ?? 'Not set' }}
                                            @endif
                                        </td>
                                        <x-staff.row-actions :edit="route('dance.assignments.edit', $assignment)" :delete="route('dance.assignments.destroy', $assignment)" />
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <form action="{{ route('dance.assignments.store', $event) }}" method="POST">
                    @csrf
                    <fieldset class="mb-4" data-check-group>
                        <legend class="form-label">Who dances? <span class="staff-muted fw-normal">Choose as many as you like.</span></legend>
                        @if ($people->isEmpty())
                            <p class="mb-0">There is nobody in the ministry yet.</p>
                        @else
                            <div class="ministry-people">
                                <label><input type="checkbox" data-check-all> <strong>Select all</strong></label>
                                @foreach ($people as $id => $name)
                                    <label>
                                        <input type="checkbox" name="people[]" value="{{ $id }}" @disabled($busy->has($id))
                                            @checked(!$busy->has($id) && in_array((string) $id, array_map('strval', (array) old('people', [])), true))>
                                        <span>{{ $name }}@if ($busy->has($id))<br><small class="staff-hint">Not available: {{ $busy[$id] }}</small>@endif</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @foreach (collect($errors->get('people'))->merge(collect($errors->get('people.*'))->flatten())->unique() as $message)
                            <p class="text-danger mt-2 mb-0" role="alert">{{ $message }}</p>
                        @endforeach
                    </fieldset>
                    <div class="staff-form-grid">
                        @include('dance.assignments.partials.fields', ['assignment' => null])
                    </div>
                    <div class="staff-form-actions">
                        <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-plus"></i> Assign dancers</button>
                    </div>
                </form>
            </div>
        </div>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection

@include('includes.ministry.assets')
