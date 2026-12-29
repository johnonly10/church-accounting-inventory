@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Members" />

        <x-white-card title="Member" :showFilters="true" :filterProps="['searchPlaceholder' => 'Name or email']">
            <div class="ministry-table--cards">
            <x-ui.table :rows="$members" item="member" empty="No members found."
                :headings="['Name', 'Email', 'Role', 'Department', 'Leader', 'Actions' => 'staff-actions']">
                @foreach ($members as $member)
                    <tr data-label="{{ $member->name }}">
                        <td class="name"><strong>{{ $member->name }}</strong></td>
                        <td data-title="Email" class="text-break">{{ $member->email }}</td>
                        <td data-title="Role">{{ $member->roleLabel() }}</td>
                        <td data-title="Department">{{ $member->department?->name ?? 'Not set' }}</td>
                        <td data-title="Leader">{{ $member->leader?->name ?? 'Not set' }}</td>
                        <td class="staff-actions">
                            @if ($service->canRemove($member))
                                <form action="{{ route($area . '.members.destroy', $member) }}" method="POST" class="d-inline"
                                    data-confirm="Take {{ $member->name }} out of the ministry?" data-confirm-text="The account stays." data-confirm-button="Remove" data-confirm-danger>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="staff-btn staff-btn--plain" aria-label="Remove {{ $member->name }} from the ministry">Remove</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            </div>
        </x-white-card>

        <x-sweet-alert entity="Member" />
    </div>
@endsection

@include('includes.ministry.assets')
