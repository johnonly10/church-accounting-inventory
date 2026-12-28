{{-- To an applicant: that it arrived, the interview or tryout, or the answer. The welcome of each ministry is in partials/accepted. --}}
<!DOCTYPE html>
<html lang="en">

<body
    style="margin: 0; padding: 24px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #111827;">
    <div style="max-width: 600px; margin: 0 auto;">
        <p>Hello {{ $application->user->name ?? 'Applicant' }}!</p>

        @if ($application->status === 'pending')
            @include('emails.partials.received')
        @elseif ($application->status === 'interview')
            @include('emails.partials.interview')
        @elseif ($application->status === 'accepted')
            @include('emails.partials.accepted')
        @else
            @include('emails.partials.declined')
        @endif

        <p>With love and blessings,</p>
        <p>
            <strong>The EWMC Family</strong><br>
            {{ config('church.name') }}<br>
            <em>"Welcome to the Friendly Church"</em>
        </p>
    </div>
</body>

</html>
