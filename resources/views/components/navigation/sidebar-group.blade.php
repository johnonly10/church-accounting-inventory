{{-- A side menu item that opens. links: [['Label', 'route.name'], ...], where route.name.index is the page. --}}
@props(['title', 'icon', 'links'])

<x-navigation.sidebar-item :title="$title" :icon="$icon" :hasArrow="true">
    @foreach ($links as [$label, $name])
        <li>
            <a href="{{ route($name . '.index') }}"
                @if (request()->routeIs($name . '.*')) data-current="true" aria-current="page" @endif>{{ $label }}</a>
        </li>
    @endforeach
</x-navigation.sidebar-item>
