{{--
    Every error page. It uses no database, no session and no built files, so it also opens when those are the problem.
    The texts are in App\Support\FriendlyError.
--}}
@php
    $error = App\Support\FriendlyError::for($status);
    $reference = $status >= 500 ? App\Http\Middleware\RequestReference::current() : null;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $error['title'] }} | {{ config('app.name') }}</title>
    <link rel="shortcut icon" href="{{ asset('Images/logo.png') }}">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body {
            display: grid;
            place-items: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 24px 16px;
            background: linear-gradient(135deg, #1a1625 0%, #2e2840 100%);
            color: #16132b;
            font: 16px/1.6 "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        main {
            width: 100%;
            max-width: 480px;
            padding: 40px 32px;
            border-radius: 24px;
            background: #fff;
            text-align: center;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
        }
        img { width: 96px; height: auto; }
        .status { margin-top: 16px; color: #4f46e5; font-weight: 700; }
        h1 { margin: 4px 0 12px; font-size: 26px; line-height: 1.25; text-wrap: balance; }
        .help { margin-top: 8px; color: #56526b; }
        .reference { margin-top: 16px; font-size: 14px; color: #56526b; }
        .reference strong { color: #16132b; letter-spacing: .06em; user-select: all; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin-top: 28px; }
        a, button {
            min-height: 48px;
            padding: 11px 24px;
            border: 1px solid #4f46e5;
            border-radius: 12px;
            background: #4f46e5;
            color: #fff;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        button { background: #fff; color: #4f46e5; }
        a:hover { background: #4338ca; }
        button:hover { background: #eef2ff; }
        :focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
        @media (max-width: 480px) {
            main { padding: 32px 20px; }
            a, button { width: 100%; }
        }
    </style>
</head>

<body>
    <main>
        <img src="{{ asset('Images/Default/logo-small.webp') }}" width="288" height="224" alt="{{ config('app.name') }}">
        <p class="status">Error {{ $status }}</p>
        <h1>{{ $error['title'] }}</h1>
        <p>{{ $error['message'] }}</p>
        <p class="help">{{ $error['help'] }}</p>

        @if ($reference)
            <p class="reference">Reference: <strong>{{ $reference }}</strong></p>
        @endif

        <div class="actions">
            @if (in_array($status, [401, 419], true))
                <a href="{{ url('/login') }}">Log in</a>
            @else
                <a href="{{ url('/') }}">Go to the home page</a>
            @endif
            <button type="button" id="back" hidden>Go back</button>
        </div>
    </main>

    <script>
        if (history.length > 1) {
            var back = document.getElementById('back');
            back.hidden = false;
            back.addEventListener('click', function () { history.back(); });
        }
    </script>
</body>

</html>
