@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Practices" />

        <x-white-card title="Practice" :create-route="route($area . '.practices.create')" :showFilters="true" :filterProps="['searchPlaceholder' => 'Event or place']">
            <x-ui.table :rows="$practices" empty="No practices found." :headings="['Practice', 'Date and time', 'Place', 'Actions' => 'staff-actions']">
                @foreach ($practices as $practice)
                    <tr data-label="{{ $practice->title() }}">
                        <td class="name"><a href="{{ route($area . '.practices.show', $practice) }}">{{ $practice->title() }}</a></td>
                        <td>{{ $practice->schedule() }}</td>
                        <td>{{ $practice->location }}</td>
                        <x-staff.row-actions :edit="route($area . '.practices.edit', $practice)" :delete="route($area . '.practices.destroy', $practice)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Practice" />
    </div>
@endsection
