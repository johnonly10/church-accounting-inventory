{{-- What the admin typed with the answer. --}}
@if ($application->reply)
    <p style="padding: 16px 20px; background: #f3f4f6; border-radius: 8px;">
        <strong>A message from the team:</strong><br>
        {!! nl2br(e($application->reply)) !!}
    </p>
@endif
