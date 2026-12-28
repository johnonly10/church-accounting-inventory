@extends('layouts.guest')

@php
    $p = config('privacy');
    $keep = fn(string $name) => $p['retention_days'][$name] ? "{$p['retention_days'][$name]} days" : null;
@endphp

@section('content')
    <x-legal.page title="Privacy Policy">
        <p>{{ config('church.name') }} cares about you, and that includes your personal information. This page says what this website keeps,
            why, who can see it, and what you can ask of us. It is written with the Philippine Data Privacy Act of 2012 (Republic Act No. 10173) in mind.</p>

        <h2>Who is responsible</h2>
        <ul>
            <li>Organization: <x-legal.confirm what="registered legal name" :value="$p['registered_name']" /></li>
            <li>Registration: <x-legal.confirm what="registration number, for example with the SEC" :value="$p['registration_number']" /></li>
            <li>Office address: <x-legal.confirm what="office address" :value="$p['office_address']" /></li>
            <li>Data Protection Officer: <x-legal.confirm what="name" :value="$p['dpo_name']" /></li>
            <li>Contact: <x-legal.confirm what="email" :value="$p['dpo_email']" />, <x-legal.confirm what="phone" :value="$p['dpo_phone']" /></li>
        </ul>

        <h2>What we keep, and why</h2>
        <div class="legal-table">
            <table>
                <thead><tr><th>Information</th><th>Why</th><th>Who can see it in the church</th></tr></thead>
                <tbody>
                    <tr><td>Your account: name, email address, password (only as a hash, nobody can read it), photo if you add one</td><td>To give you an account and to know who we are talking with</td><td>Pastors, leaders. Ministry teams see the names of their members and applicants.</td></tr>
                    <tr><td>Your place in the church: department, cell group leader, ministry, position</td><td>To organize our ministries and care for our members</td><td>Pastors, leaders, the team of your ministry</td></tr>
                    <tr><td>Ministry applications: contact number, your reason, your experience, interview and answer</td><td>To answer your application</td><td>The team of that ministry</td></tr>
                    <tr><td>Service: assignments, practices, tasks, attendance, seating duties</td><td>To plan our services and events</td><td>The team of that ministry</td></tr>
                    <tr><td>Events you join</td><td>To prepare the event</td><td>Leaders</td></tr>
                    <tr><td>Lessons, quiz answers, results and certificates</td><td>To show your progress</td><td>Leaders</td></tr>
                    <tr><td>Messages you send us, and our replies</td><td>To answer you</td><td>Leaders</td></tr>
                    <tr><td>Children: see <a href="#children">below</a></td><td>To take care of them safely</td><td>The posterity team</td></tr>
                    <tr><td>Offerings and expenses: a name, amount, date and way of payment, when it is written down</td><td>For the finance records of the church</td><td>Finance staff</td></tr>
                    <tr><td>Technical data: internet (IP) address, kind of browser, sign-ins, and a record of important actions</td><td>To keep the website safe and to find out what happened when something goes wrong</td><td>Pastors, the person who takes care of the website</td></tr>
                </tbody>
            </table>
        </div>
        <p>Most of this comes from you. Church workers can add your ministry, position or attendance. If you sign in with Google, Google gives us your name and email address.</p>

        <h2 id="sensitive">Sensitive personal information</h2>
        <p>The law gives extra protection to some information. Being a member of a church, or serving in one of its ministries, can show your
            <strong>religious affiliation</strong>. Medical notes of a child are <strong>health information</strong>. We use this only for the
            purposes above and we do not sell it.</p>

        <h2>Our legal basis</h2>
        <p>We ask for your agreement when you make an account, and separately when a parent or guardian writes medical notes of a child.
            <x-legal.confirm what="the legal basis for each kind of information, checked by a lawyer or the Data Protection Officer" /></p>

        <h2 id="children">Children</h2>
        <p>Parents and guardians can register a child for activities. We then keep the child's name, birthdate, an emergency contact and number, medical notes
            if you write them, the activities, attendance, and the permission that you sign. Medical notes and emergency contacts are encrypted in our database.
            Only a parent or guardian may register a child. Please write only the medical notes that we need to keep the child safe.</p>

        <h2>Who else receives information</h2>
        <ul>
            <li>The company that hosts this website and its database: <x-legal.confirm what="name of the hosting company and where the data is stored" /></li>
            <li>The company that delivers our emails: <x-legal.confirm what="name of the email service" /></li>
            <li>Google, only if you choose to sign in with Google</li>
            <li>YouTube, Vimeo or Unsplash, only when you open a lesson that shows one of their videos or pictures</li>
            <li>Authorities, when the law requires it</li>
        </ul>
        <p>Some of these companies may keep data outside the Philippines. <x-legal.confirm what="agreements with these companies" /></p>
        <p>We use no advertising and no tracking services.</p>

        <h2>How long we keep it</h2>
        <ul>
            <li>Messages: <x-legal.confirm what="how long" :value="$keep('contacts')" /></li>
            <li>Applications that were declined or cancelled: <x-legal.confirm what="how long" :value="$keep('closed_applications')" /></li>
            <li>Privacy requests, after they are closed: <x-legal.confirm what="how long" :value="$keep('privacy_requests')" /></li>
            <li>The record of important actions: <x-legal.confirm what="how long" :value="$keep('audit_logs')" /></li>
            <li>Accounts, children's records and finance records: <x-legal.confirm what="how long, also looking at tax and other laws" /></li>
        </ul>

        <h2>How we protect it</h2>
        <p>The website uses an encrypted connection, passwords are kept as hashes, each church worker sees only the pages of their role, and important actions are
            recorded. No website can promise complete safety. If a breach puts you at risk, we will tell you and the National Privacy Commission as the law requires.</p>

        <h2>Your rights</h2>
        <p>Under the Data Privacy Act you can ask to be informed, to see your information, to correct it, to object, to have it blocked or erased, to receive a copy, and
            to withdraw an agreement you gave. You can also claim damages, and complain to the National Privacy Commission
            (<a href="https://privacy.gov.ph" rel="noopener" target="_blank">privacy.gov.ph</a>). Some records may have to stay when a law requires it; we will tell you if so.</p>
        <p><a href="{{ route('privacy-requests.create') }}">Send a data privacy request</a>. It is free, and you do not need an account.</p>

        <h2>Changes</h2>
        <p>If this policy changes, the current version will be on this page. Version: {{ $p['version'] }}.</p>
    </x-legal.page>
@endsection
