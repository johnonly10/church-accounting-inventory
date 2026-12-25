{{-- The editor of the lineup, inside a form. Needs $songs, and $event or null. Works with ministry.js. --}}
@php
    $rows = session()->hasOldInput() ? (old('songs') ?: []) : ($event?->lineup ?? collect())->map(fn($item) => [
        'id' => $item->id,
        'title' => $item->song->title,
        'artist' => $item->song->artist,
        'link' => $item->song->link,
        'song_key' => $item->song_key,
        'notes' => $item->notes,
    ])->all();
    $songErrors = collect($errors->get('songs*'))->flatten()->unique();
@endphp

@if ($songErrors->isNotEmpty())
    <div class="alert alert-danger" role="alert">
        @foreach ($songErrors as $message)
            <div>{{ $message }}</div>
        @endforeach
    </div>
@endif
<div data-lineup>
    @foreach ($rows as $row)
        @include('music.events.partials.song', ['row' => $row])
    @endforeach
</div>
<p data-lineup-empty hidden>No songs yet.</p>
<datalist id="known-songs">
    @foreach ($songs->pluck('title')->unique() as $title)
        <option value="{{ $title }}"></option>
    @endforeach
</datalist>
<button type="button" class="staff-btn staff-btn--plain mt-3" data-song-add><i class="fas fa-plus"></i> Add song</button>
<template data-lineup-template>@include('music.events.partials.song', ['row' => []])</template>
<script type="application/json" data-lineup-songs>@json($songs)</script>
