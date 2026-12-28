@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="'Who Joined ' . $event->name" active="Who Joined" home="Events" :home-route="route($area . '.events.index')" />

        <x-white-card title="Events" home-label="Back to" :home-route="route($area . '.events.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name of the member',
        ]">
            <p class="mb-3">
                {{ $event->schedule() }}, {{ $event->location }}.
                <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener">See the event page</a>
            </p>

            <x-ui.table :rows="$members" empty="No members found." :headings="['Name', 'Email', 'Department', 'Ministry', 'Joined on']">
                @foreach ($members as $member)
                    <tr data-label="{{ $member->name }}">
                        <td class="name">{{ $member->name }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->department?->name }}</td>
                        <td>{{ $member->ministry?->name }}</td>
                        <td class="text-nowrap">{{ $member->pivot->created_at->format('M j, Y, g:i A') }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>
    </div>
@endsection
