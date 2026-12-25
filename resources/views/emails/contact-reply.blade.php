<!DOCTYPE html>
<html lang="en">

<body
    style="margin: 0; padding: 24px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #111827;">
    <p>Hello {{ $contact->name }},</p>

    <p>{!! nl2br(e($reply)) !!}</p>

    <p style="margin-top: 32px; padding-top: 16px; border-top: 1px solid #e5e7eb; color: #6b7280;">
        Your message on {{ $contact->created_at->timezone('Asia/Manila')->format('F j, Y') }}:<br>
        {!! nl2br(e($contact->message)) !!}
    </p>

    <p>Sincerely,</p>
    <p>EWMC Family</p>
</body>

</html>
