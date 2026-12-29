{{-- Needs $files and $area, 'it' or 'support' --}}
@foreach ($files as $file)
    <a href="{{ route("{$area}.attachments.show", $file) }}" class="ticket-file" target="_blank" rel="noopener">
        <i class="fas {{ $file->isPicture() ? 'fa-image' : 'fa-paperclip' }}" aria-hidden="true"></i>
        <span>{{ $file->original_filename }}</span>
        <small>{{ Number::fileSize($file->file_size) }}</small>
    </a>
@endforeach
