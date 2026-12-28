@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$practice->title()" active="Practice" home="Practices" :home-route="route($area . '.practices.index')" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar">
                    <p><strong>{{ $practice->schedule() }}</strong><br>{{ $practice->location }}</p>
                    <div>
                        <a href="{{ route($area . '.practices.edit', $practice) }}" class="staff-btn staff-btn--primary"><i class="fas fa-pen"></i> Edit</a>
                    </div>
                </div>
                @if ($practice->notes)
                    <p class="staff-message">{{ $practice->notes }}</p>
                @endif
                @if ($practice->musicEvent?->lineup->isNotEmpty())
                    <h2 class="staff-section-title mt-4">Songs</h2>
                    <ol class="list-unstyled mb-0">
                        @foreach ($practice->musicEvent->lineup as $item)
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

        <div class="white_card staff-card staff-form-card mb_30">
            <x-white-card-header title="Attendance" subTitle="Mark who came." />
            <div class="white_card_body">
                @if ($people->isEmpty())
                    <p class="mb-0">There is nobody in the ministry yet.</p>
                @else
                    <form action="{{ route($area . '.practices.attendance', $practice) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="ministry-marks">
                            @foreach ($people as $person)
                                <label for="attendance-{{ $person->id }}">{{ $person->name }}</label>
                                <select class="form-select" id="attendance-{{ $person->id }}" name="attendance[{{ $person->id }}]">
                                    <option value="">Not marked</option>
                                    @foreach ($practice::getAttendanceOptions() as $value => $label)
                                        <option value="{{ $value }}" @selected(($attendance[$person->id] ?? null) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            @endforeach
                        </div>
                        <div class="staff-form-actions">
                            <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Save attendance</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Practice" />
    </div>
@endsection

@include('includes.ministry.assets')
