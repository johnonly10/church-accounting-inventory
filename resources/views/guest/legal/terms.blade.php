@extends('layouts.guest')

@section('content')
    <x-legal.page title="Terms and Conditions">
        <p>These terms apply when you use the {{ config('church.name') }} website. By using it, you agree to them.</p>

        <h2>Using this website</h2>
        <p>You may browse the site, read the Pepsol lessons and share links to them for personal, family and church use. Please do not misuse the site, try to open
            accounts or areas that are not yours, test its security without our written permission, or disrupt it for others.</p>

        <h2>Your account</h2>
        <p>Give accurate information, use your own email address, keep your password private, and tell us if you think someone else used your account. If you are under 18,
            please ask a parent or guardian first. <x-legal.confirm what="the lowest age for an own account" /></p>

        <h2>Registering a child</h2>
        <p>Only a parent or legal guardian may register a child, write medical notes about a child, or sign a permission.</p>

        <h2>Ministries and events</h2>
        <p>Sending an application does not mean that you are accepted. Schedules and events can change. We will do our best to tell you in time.</p>

        <h2>What you send us</h2>
        <p>What you write stays yours. You allow us to use it to answer you and to run our ministries. Please follow our
            <a href="{{ route('guidelines') }}">Community Guidelines</a>.</p>

        <h2>Content of this website</h2>
        <p>See the <a href="{{ route('copyright') }}">Copyright Notice</a>.</p>

        <h2>Suspending an account</h2>
        <p>We may limit or close an account that is misused or that puts others at risk. If you think we made a mistake, please write to us.</p>

        <h2>Other websites</h2>
        <p>We link to services such as Facebook. We do not control them, and their own terms apply.</p>

        <h2>No guarantee</h2>
        <p>We try to keep the site correct and available, but errors can happen. Please confirm important details with us before you rely on them.
            Nothing here takes away rights that the law gives you.</p>

        <h2>Law</h2>
        <p>Philippine law applies. <x-legal.confirm what="the place of the courts, and any limits of liability, checked by a lawyer" /></p>

        <h2>Changes and questions</h2>
        <p>We may update these terms, and the current version will always be on this page. For questions, see our
            <a href="{{ route('contact.index') }}">contact page</a>. Our <a href="{{ route('privacy') }}">Privacy Policy</a> explains how we handle personal information.</p>
    </x-legal.page>
@endsection
