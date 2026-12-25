{{-- Song and choreography. Needs $event with its lineup, and $assignment or null. --}}
<x-staff.field name="music_lineup_id" label="Song" :value="$assignment?->music_lineup_id" placeholder="The whole event"
    :options="$event->lineup->mapWithKeys(fn($item) => [$item->id => $item->position . '. ' . $item->label()])" />
<x-staff.field name="choreography" label="Choreography" :value="$assignment?->choreography?->name" list="choreographies" maxlength="255"
    hint="Optional. It is kept with the song, so you can use it again." />
<x-staff.field name="video_link" label="Video link" type="url" :value="$assignment?->choreography?->video_link" placeholder="https://" maxlength="500" />
<datalist id="choreographies">
    @foreach ($event->lineup->flatMap(fn($item) => $item->song->choreographies)->pluck('name')->unique() as $name)
        <option value="{{ $name }}"></option>
    @endforeach
</datalist>
