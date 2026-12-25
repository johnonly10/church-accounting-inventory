{{-- One song of the lineup form. Names and ids are filled in by ministry.js. --}}
<div class="lineup-song">
    <input type="hidden" data-name="id" value="{{ $row['id'] ?? '' }}">
    @foreach ([
        'title' => ['Song', 255, 'lineup-title'],
        'artist' => ['Artist', 255, 'lineup-artist'],
        'song_key' => ['Key', 20, 'lineup-key'],
        'link' => ['Link', 500, 'lineup-link'],
    ] as $name => [$label, $max, $class])
        <div class="{{ $class }}">
            <label class="form-label" data-label-for="{{ $name }}">{{ $label }}</label>
            <input class="form-control" data-name="{{ $name }}" value="{{ $row[$name] ?? '' }}" maxlength="{{ $max }}"
                type="{{ $name === 'link' ? 'url' : 'text' }}"
                @if ($name === 'title') list="known-songs" required @endif
                @if ($name === 'link') placeholder="https://" @endif>
        </div>
    @endforeach
    <div class="lineup-buttons">
        <button type="button" class="staff-btn staff-btn--plain" data-song-up title="Move up" aria-label="Move this song up"><i class="fas fa-arrow-up"></i></button>
        <button type="button" class="staff-btn staff-btn--plain" data-song-remove title="Remove" aria-label="Remove this song"><i class="fas fa-times"></i></button>
    </div>
    <div class="lineup-notes">
        <label class="form-label" data-label-for="notes">Notes</label>
        <input type="text" class="form-control" data-name="notes" value="{{ $row['notes'] ?? '' }}" maxlength="255">
    </div>
</div>
