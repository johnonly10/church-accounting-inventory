<p>Warm greetings from the EWMC Family!</p>

<p>Thank you for applying to the <strong>{{ $application->ministry->name }}</strong>. We are happy to let you know that <strong>we have received your application!</strong></p>

<p>Your willingness to serve is a blessing to our church family. Every ministry begins with a willing heart, and we are grateful that you have offered yours.</p>

<p><strong>Here is what you sent us:</strong></p>

<p style="padding: 16px 20px; background: #f3f4f6; border-radius: 8px;">
    <strong>Ministry:</strong> {{ $application->ministry->name }}<br>
    @if ($application->part)
        <strong>For:</strong> {{ $application->part }}<br>
    @endif
    <strong>Date sent:</strong> {{ $application->created_at->format('l, F j, Y, g:i A') }}<br>
    <strong>Contact number:</strong> {{ $application->contact_number }}
</p>

<p>Our team will now review your application. We will email you when there is an interview{{ count($application::getInterviewOptions($application->ministry->roletype)) > 1 ? ', a tryout,' : '' }} or an answer.</p>

<p>You can follow your application in <a href="{{ \App\Support\ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']) }}">your account</a>.</p>

<p><strong>Thank you for your heart to serve. May God bless you!</strong></p>
