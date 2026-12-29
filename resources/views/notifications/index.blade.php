@php
    $user = auth()->user();
    $office = $user->worksInOffice();
    $show = request('show');
    $filtered = request()->hasAny(['show', 'category', 'search']);
    $unread = $user->unreadNotifications()->count();
@endphp

@extends($office ? 'layouts.' . strtolower($user->roletype) : 'layouts.member')

@section('content')
    @unless ($office)
        <div class="ewmc-pepsol">
            <x-hero-section title="Notifications" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Notifications']]" />
            <div class="pp-wrap pp-body">
    @endunless

    <div class="nt-page">
        @if ($office)
            <h1 class="nt-page__title">Notifications</h1>
        @endif

        <div class="nt-page__bar">
            <nav class="nt-tabs" aria-label="Which notifications">
                @foreach (['' => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $value => $label)
                    <a href="{{ route('notifications.index', array_filter(['show' => $value, 'category' => request('category'), 'search' => request('search')])) }}"
                        @if ((string) $show === $value) aria-current="page" @endif>{{ $label }}@if ($value === 'unread' && $unread) <span>{{ $unread }}</span>@endif</a>
                @endforeach
            </nav>

            <form method="GET" class="nt-filter" role="search" data-search-form>
                @if ($show)
                    <input type="hidden" name="show" value="{{ $show }}">
                @endif
                <label class="nt-sr" for="nt-category">Category</label>
                <select name="category" id="nt-category" onchange="this.form.requestSubmit()">
                    <option value="">All categories</option>
                    @foreach (\App\Support\Notice::CATEGORIES as $value => $label)
                        <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label class="nt-sr" for="nt-search">Search</label>
                <input type="search" name="search" id="nt-search" value="{{ request('search') }}" placeholder="Search" maxlength="100">
                <button type="submit" class="nt-button">Search</button>
            </form>
        </div>

        <div class="nt-page__actions">
            <p>{{ $notifications->total() }} {{ Str::plural('notification', $notifications->total()) }}</p>
            @if ($unread)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="nt-button">Mark all as read</button>
                </form>
            @endif
            @if ($user->readNotifications()->exists())
                <form action="{{ route('notifications.destroy-read') }}" method="POST" data-confirm="Delete all read notifications?"
                    data-confirm-text="The unread ones stay. This cannot be undone." data-confirm-button="Delete" data-confirm-danger>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nt-button">Delete read</button>
                </form>
            @endif
        </div>

        <a class="nt-news" href="{{ route('notifications.index') }}" hidden>There are new notifications. Show them</a>

        @if ($notifications->isEmpty())
            <div class="nt-none">
                <x-notifications.icon name="bell" />
                <h2>{{ $filtered ? 'Nothing found' : 'Nothing here yet' }}</h2>
                <p>{{ $filtered ? 'Try another word or category.' : 'We will tell you here when there is news for you.' }}</p>
                @if ($filtered)
                    <a class="nt-button" href="{{ route('notifications.index') }}">Show all</a>
                @endif
            </div>
        @else
            <ul class="nt-list nt-list--page">
                @foreach ($notifications as $item)
                    <li @class(['nt-item', 'is-' . $item['level'], 'is-unread' => !$item['read']])>
                        <a class="nt-item__link" href="{{ $item['url'] }}">
                            <span class="nt-item__icon"><x-notifications.icon :name="$item['icon']" /></span>
                            <span class="nt-item__copy">
                                <strong>@unless ($item['read'])<span class="nt-sr">Unread: </span>@endunless{{ $item['title'] }}</strong>
                                <span class="nt-item__text">{{ $item['message'] }}</span>
                                <small>{{ $item['category'] }} · <time datetime="{{ date('c', $item['time']) }}" title="{{ $item['date'] }}">{{ $item['when'] }}</time></small>
                            </span>
                        </a>
                        <form action="{{ route('notifications.update', $item['id']) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="read" value="{{ $item['read'] ? 0 : 1 }}">
                            <button type="submit" class="nt-button nt-button--quiet" aria-label="Mark as {{ $item['read'] ? 'unread' : 'read' }}: {{ $item['title'] }}">{{ $item['read'] ? 'Mark unread' : 'Mark read' }}</button>
                        </form>
                        <form action="{{ route('notifications.destroy', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="nt-item__delete" aria-label="Delete: {{ $item['title'] }}"><x-notifications.icon name="trash" /></button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <div class="nt-pages">{{ $notifications->links() }}</div>
        @endif
    </div>

    @unless ($office)
            </div>
        </div>
    @endunless
@endsection

@push('scripts')
    <script>
        // The list does not move while someone reads it
        document.addEventListener('notifications:changed', (event) => {
            const shown = @json($unread);
            document.querySelector('.nt-news').hidden = event.detail.unread <= shown;
        });
    </script>
@endpush
