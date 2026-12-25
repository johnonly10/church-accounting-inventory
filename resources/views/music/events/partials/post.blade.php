{{-- The team, practices and songs of an event. Needs $people, $team, $others and $songs, and $event or null. --}}
@php
    $practices = session()->hasOldInput() ? (old('practices') ?: []) : ($event?->practices ?? collect())->map(fn($practice) => [
        'id' => $practice->id,
        'date' => $practice->starts_at->format('Y-m-d'),
        'from' => $practice->starts_at->format('H:i'),
        'to' => $practice->ends_at->format('H:i'),
        'location' => $practice->location,
    ])->all();
@endphp
{{-- Sent when every line is removed, so an empty list is saved as empty. --}}
<input type="hidden" name="practices" value="">
<input type="hidden" name="songs" value="">
<h2 class="staff-section-title">Team</h2>
<p class="staff-hint staff-field--wide mb-0" data-availability-note aria-live="polite">Choose the start and end first. Then people who are not free cannot be chosen.</p>
<p class="staff-hint staff-field--wide mb-0">One person can play one instrument, and can also be one of the singers.</p>
@if ($others->isNotEmpty())
    <p class="staff-hint staff-field--wide mb-0">Also in the team: {{ $others->map(fn($item) => $item->user->name . ' (' . $item->part . ')')->join(', ') }}. Change them on the page of the event.</p>
@endif
@php
    $singer = 0;
@endphp
@foreach (\App\Models\Music\MusicAssignment::SLOTS as $slot => $part)
    <div class="staff-field">
        <label class="form-label" for="team-{{ $slot }}">{{ $part }}{{ $part === 'Singer' ? ' ' . ++$singer : '' }}</label>
        <select id="team-{{ $slot }}" name="team[{{ $slot }}]" data-team="{{ in_array($part, \App\Models\Music\MusicAssignment::INSTRUMENTS) ? 'instrument' : 'singer' }}" @class(['form-select', 'is-invalid' => $errors->has("team.{$slot}")])>
            <option value="">Nobody</option>
            @foreach ($people as $id => $name)
                <option value="{{ $id }}" @selected((string) (session()->hasOldInput() ? old("team.{$slot}") : ($team[$slot]->user_id ?? '')) === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
        @error("team.{$slot}")
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<h2 class="staff-section-title">Practices</h2>
<div class="staff-field--wide">
    <div data-practices>
        @foreach ($practices as $i => $row)
            @include('music.events.partials.practice')
        @endforeach
    </div>
    <button type="button" class="staff-btn staff-btn--plain mt-3" data-practice-add><i class="fas fa-plus"></i> Add practice</button>
    <template data-practice-template>@include('music.events.partials.practice', ['i' => '__i__', 'row' => []])</template>
</div>

<h2 class="staff-section-title">Songs</h2>
<div class="staff-field--wide">
    @include('music.events.partials.songs', ['event' => $event])
</div>
