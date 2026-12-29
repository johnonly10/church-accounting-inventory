{{-- The bell in the menu bar, for everyone who is signed in --}}
@props(['class' => ''])

@inject('service', 'App\Http\Services\Notifications\NotificationService')

@php
    $summary = $service->summary(auth()->user());
    $connection = config('broadcasting.connections.reverb');
    $settings = [
        'latest' => route('notifications.latest', absolute: false),
        'readAll' => route('notifications.read-all', absolute: false),
        'token' => csrf_token(),
        'user' => auth()->id(),
        // Only the public key. The secret stays on the server
        'reverb' => config('broadcasting.default') === 'reverb' && $connection['key'] && $connection['browser']['host']
            ? ['key' => $connection['key'], 'auth' => url('/broadcasting/auth')] + $connection['browser']
            : null,
    ];
@endphp

@once
    @push('styles')
        @vite('resources/css/components/notifications.css')
    @endpush

    @push('scripts')
        @vite('resources/js/components/notifications.js')
    @endpush
@endonce

<div class="nt" data-bell="{{ json_encode($settings) }}" data-newest="{{ $summary['newest'] }}">
    <a href="{{ route('notifications.index') }}" class="nt-bell {{ $class }}" aria-controls="notifications-panel"
        aria-label="{{ $summary['unread'] ? "Notifications, {$summary['unread']} unread" : 'Notifications' }}">
        <x-notifications.icon name="bell" />
        <span class="nt-badge" aria-hidden="true" @if (!$summary['unread']) hidden @endif>{{ $summary['unread'] > 99 ? '99+' : $summary['unread'] }}</span>
    </a>

    <div class="nt-panel" id="notifications-panel" role="region" aria-label="Notifications">
        <div class="nt-panel__head">
            <strong>Notifications</strong>
            <button type="button" class="nt-read-all" @if (!$summary['unread']) hidden @endif>Mark all as read</button>
        </div>
        <ul class="nt-list"><li class="nt-empty">Loading…</li></ul>
        <a class="nt-panel__all" href="{{ route('notifications.index') }}">See all notifications</a>
    </div>

    <span class="nt-sr nt-spoken" role="status"></span>

    @foreach (['close', ...array_keys(\App\Support\Notice::CATEGORIES)] as $name)
        <template id="nt-{{ $name }}"><x-notifications.icon :$name /></template>
    @endforeach
</div>
