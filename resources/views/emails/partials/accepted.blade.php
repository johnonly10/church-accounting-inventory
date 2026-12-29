@php
    [$belief, $journey, $together, $closing] = [
        'DANCE' => [
            'We believe that every talent is a gift from God, and every willing heart has a beautiful purpose in His kingdom.',
            'May this be the beginning of a meaningful journey where you can grow in faith, discover your potential, build lasting friendships, and use your gifts to glorify God.',
            'Together, let us serve with passion, move with purpose, and worship through every step!',
            'We are excited to serve, grow, and glorify God together!',
        ],
        'MUSIC' => [
            'We believe that music is a beautiful gift from God, and through every song, melody, and instrument, we have the opportunity to touch hearts, inspire faith, and lead others into His presence.',
            'May this be the beginning of a meaningful journey where you can nurture your God-given talents, grow spiritually, build lasting friendships, and use your voice and musical abilities to glorify His name.',
            'Together, let us create melodies of faith, sing with purpose, and worship with hearts devoted to God!',
            'Let every note we play and every song we sing bring glory to God!',
        ],
        'POSTERITY' => [
            'We believe that every generation carries a purpose and that the seeds of faith planted today will continue to flourish in the generations to come.',
            "May this be the beginning of a meaningful journey where you can grow in wisdom, strengthen your faith, develop your God-given potential, and become an inspiration to others through your words, actions, and dedication to God's purpose.",
            "Together, let us build a foundation of faith, nurture meaningful relationships, and become a generation that stands firm in God's love and truth!",
            'Let us grow in faith, walk in purpose, and leave a legacy that glorifies God!',
        ],
        'MEDIA' => [
            'We believe that every captured moment, every creative idea, and every message shared has the power to inspire, encourage, and spread the love of God to others.',
            'May this be the beginning of a meaningful journey where you can develop your creativity, strengthen your technical abilities, discover new opportunities, and use your God-given talents to communicate His message and touch lives beyond the walls of our church.',
            "Together, let us create with purpose, serve with excellence, and use every platform as an opportunity to share God's goodness!",
            "Let our creativity become a powerful instrument for God's glory!",
        ],
        'MAINTENANCE' => [
            "We believe that every repair, every clean room, and every quiet act of service is an offering to God, and that caring for His house helps every person who enters it feel welcome.",
            'May this be the beginning of a meaningful journey where you can grow in faith, strengthen your skills, build lasting friendships, and use your God-given abilities to keep our church a safe and beautiful place of worship.',
            "Together, let us work with willing hands, serve with humble hearts, and care for God's house with excellence!",
            'Let the work of our hands bring glory to God!',
        ],
        'USHERING' => [
            'We believe that every warm smile, every kind greeting, and every helping hand can open a heart to the love of God.',
            'May this be the beginning of a meaningful journey where you can grow in faith, develop a servant\'s heart, build lasting friendships, and use your God-given gift of hospitality to make every person feel at home.',
            'Together, let us welcome with joy, serve with humility, and guide others into His presence!',
            'Let every greeting we give reflect the love of God!',
        ],
        // The Finance Ministry
        'STAFF' => [
            'We believe that every gift given to God is precious, and that caring for it with honesty and love is a beautiful act of worship.',
            'May this be the beginning of a meaningful journey where you can grow in faith, strengthen your skills, build lasting friendships, and use your God-given wisdom to be a faithful steward of His blessings.',
            'Together, let us serve with integrity, work with grateful hearts, and care well for all that God has entrusted to our church!',
            'Let our faithfulness in every little thing bring glory to God!',
        ],
    ][$application->ministry->roletype] ?? [null, null, null, 'We are excited to serve, grow, and glorify God together!'];
@endphp
<p>With grateful hearts and great joy, we are delighted to announce that your application has been officially accepted!</p>

<p><strong>Congratulations! We warmly welcome you to the {{ $application->ministry->name }} of {{ config('church.name') }}!</strong></p>

@if ($belief)
    <p>{{ $belief }}</p>
    <p>{{ $journey }}</p>
@endif

<p>We are truly blessed to have you become part of this ministry. {{ $together }}</p>

@include('emails.partials.reply')

<p>You may now view the details and status of your application through <a href="{{ \App\Support\ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']) }}">your account</a>.</p>

<p><strong>Welcome to the family! {{ $closing }}</strong></p>
