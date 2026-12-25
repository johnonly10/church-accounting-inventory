@php
    $type = strtolower($application->interviewLabel());
@endphp
<p>Warm greetings from the EWMC Family!</p>

<p>First and foremost, thank you for taking the time to apply and for expressing your willingness to become part of the <strong>{{ $application->ministry->name }}</strong>. We sincerely appreciate your interest, dedication, and desire to serve alongside our church family.</p>

<p>We are pleased to inform you that <strong>your application has progressed to the {{ $type }} stage!</strong></p>

<p>This is an exciting step in your journey with us. We look forward to getting to know you better, learning more about your talents and experiences, and discovering how we can grow and serve together in God's ministry.</p>

<p><strong>Here are the details of your upcoming {{ $type }}:</strong></p>

<p style="padding: 16px 20px; background: #f3f4f6; border-radius: 8px;">
    @if ($application->part)
        <strong>For:</strong> {{ $application->part }}<br>
    @endif
    <strong>Date and Time:</strong> {{ $application->interview_at->format('l, F j, Y, g:i A') }}<br>
    <strong>Place:</strong> {{ $application->interview_place }}
    @if ($application->interviewer)
        <br><strong>With:</strong> {{ $application->interviewer->name }}
    @endif
</p>

<p>We encourage you to come with an open heart, a positive attitude, and a willingness to share your experiences and passion for serving God.</p>

<p>Remember, this journey is not just about joining a ministry; it is about discovering your purpose, developing your God-given gifts, and becoming part of a community that grows together in faith.</p>

<p>You can also see these details in <a href="{{ \App\Support\ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']) }}">your account</a>.</p>

<p>We are excited to meet you and take this next step with you!</p>

<p><strong>Thank you for choosing to be part of God's work. We look forward to seeing you!</strong></p>
