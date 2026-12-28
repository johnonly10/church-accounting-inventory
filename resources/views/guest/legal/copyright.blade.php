@extends('layouts.guest')

@section('content')
    <x-legal.page title="Copyright Notice">
        <p>© {{ date('Y') }} {{ config('church.name') }}. The Intellectual Property Code of the Philippines (Republic Act No. 8293) protects the content of this website.</p>

        <h2>What belongs to whom</h2>
        <p>The text, lessons, pictures and logo on this site belong to {{ config('church.name') }} or to their respective owners.
            <x-legal.confirm what="who owns the lessons, photos and logo, and which permissions the church has for songs, Bible translations and pictures of others" /></p>

        <h2>What you may do</h2>
        <p>You may read, print and share links to the lessons for personal, family and church use, with the name of the church. Please ask us before you republish, change or sell them.</p>

        <h2>Songs, videos and Bible texts</h2>
        <p>Songs, videos and Bible translations belong to their authors and publishers. Our permission does not cover them.</p>

        <h2>Photos of people</h2>
        <p>If you are in a photo here and do not want that, tell us with a <a href="{{ route('privacy-requests.create') }}">data privacy request</a>.</p>

        <h2>Did we use your work?</h2>
        <p>If something here is yours and is used without permission, please write to us through the <a href="{{ route('contact.index') }}">contact page</a> or
            <x-legal.confirm what="email for copyright questions" :value="config('church.email')" />. Tell us which work it is, where it is on this site, and how to reach you. We will look at it with care.</p>
    </x-legal.page>
@endsection
