@extends('layouts.guest')

@section('content')
    <x-legal.page title="Cookie Policy">
        <p>A cookie is a small text that a website keeps in your browser. This website uses only what it needs to work. There are no advertising cookies and no
            tracking cookies, so there is nothing to accept or refuse.</p>

        <h2>Cookies we use</h2>
        <div class="legal-table">
            <table>
                <thead><tr><th>Cookie</th><th>What it does</th><th>How long</th></tr></thead>
                <tbody>
                    <tr><td>{{ config('session.cookie') }}</td><td>Remembers your visit, and that you are signed in</td><td>{{ config('session.lifetime') }} minutes after your last page</td></tr>
                    <tr><td>XSRF-TOKEN</td><td>Makes sure that a form was sent from this website and not by someone else</td><td>{{ config('session.lifetime') }} minutes after your last page</td></tr>
                    <tr><td>remember_web_…</td><td>Keeps you signed in on your own device, only if you choose "Remember me" or sign in with Google</td><td>About 400 days, or until you sign out</td></tr>
                </tbody>
            </table>
        </div>

        <h2>Saved in your browser</h2>
        <p>Some pages also remember a choice in your browser: how the lessons are shown, answers of a quiz that you have not sent yet, and whether the office menu is open.
            These are not sent to us until you send the quiz.</p>

        <p>When you are signed in, your browser also remembers which notification it already showed, so you do not see the same message twice.</p>

        <h2>Other services</h2>
        <p>If you sign in with Google, or open a lesson with a YouTube or Vimeo video, that service can set its own cookies under its own policy.</p>

        <h2>Your choice</h2>
        <p>You can delete or block cookies in the settings of your browser. Without them you can still read the public pages, but you cannot sign in or send forms.</p>
    </x-legal.page>
@endsection
