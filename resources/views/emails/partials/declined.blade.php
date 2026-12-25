<p>Warm greetings from the EWMC Family!</p>

<p>Thank you for applying to the <strong>{{ $application->ministry->name }}</strong>. We are grateful for your time and for your desire to serve God alongside our church family.</p>

<p>After prayerful consideration, your application was not accepted this time. We know this may not be the answer you hoped for, and we want you to know that your willing heart is truly appreciated.</p>

@include('emails.partials.reply')

<p>Every person has a place and a purpose in God's kingdom. You are welcome to apply again, or to join another ministry, whenever applications are open. You can see them in <a href="{{ \App\Support\ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']) }}">your account</a>.</p>

<p>We are glad that you are part of our church family, and we look forward to seeing you!</p>
