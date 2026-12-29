{{-- Messages after an action. resources/js/alerts/page.js shows them as pop-ups --}}
@php
    $flash = array_filter([
        'success' => session('success') ?? session('toast'),
        'error' => session('error') ?? session('failed'),
        'notice' => session('notice'),
    ]);
@endphp

@if ($flash)
    <script type="application/json" id="flash">@json($flash)</script>
    <noscript>
        @foreach ($flash as $message)
            <p role="status" style="margin: 16px; padding: 12px 16px; border: 1px solid #fcd34d; border-radius: 12px; background: #fffbeb; color: #78350f">{{ $message }}</p>
        @endforeach
    </noscript>
@endif
