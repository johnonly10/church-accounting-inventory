@extends('layouts.guest')

@section('content')
    <x-legal.page title="Community Guidelines">
        <p>This website is a home for our church family and for everyone who visits. Please help us keep it kind and safe.</p>

        <h2>Please do</h2>
        <ul>
            <li>Speak with love and respect, also when you disagree.</li>
            <li>Use your own name, email address and photo.</li>
            <li>Keep what you learn about others in a ministry private.</li>
            <li>Tell a leader when something worries you, especially about a child.</li>
        </ul>

        <h2>Please do not</h2>
        <ul>
            <li>Insult, threaten, bully or shame anyone.</li>
            <li>Pretend to be someone else, or use the account of someone else.</li>
            <li>Share personal information, health details or photos of others without their permission. For children, ask the parent or guardian.</li>
            <li>Send harmful files, spam, scams, or anything sexual, violent or against the law.</li>
            <li>Try to open pages or records that are not yours.</li>
        </ul>

        <h2>When something goes wrong</h2>
        <p>Write to us through the <a href="{{ route('contact.index') }}">contact page</a>. If someone is in danger, please call the local emergency number (911) first.
            We may remove content or limit an account, and we will report crimes to the authorities when needed.</p>
        <p>Person to talk to about the safety of children: <x-legal.confirm what="name and contact" /></p>
    </x-legal.page>
@endsection
