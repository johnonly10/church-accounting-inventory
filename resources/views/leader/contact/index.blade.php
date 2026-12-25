@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Contacts" />

        <x-white-card title="Contact Messages" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, email or message',

            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Value' => request('status'),
            'filter1Options' => ['pending' => 'Waiting', 'replied' => 'Replied'],
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Sent</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr data-label="{{ $contact->name }}">
                                <td class="name">{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->message, 60) }}</td>
                                <td><span @class(['staff-tag', 'staff-tag--good' => $contact->latestReply])>{{ $contact->latestReply ? 'Replied' : 'Waiting' }}</span></td>
                                <td class="text-nowrap">{{ $contact->created_at->timezone('Asia/Manila')->format('M j, Y, g:i A') }}</td>
                                <td class="staff-actions">
                                    <a href="{{ route('leader.contacts.show', $contact->id) }}" class="btn btn-sm btn-outline-primary border-0" title="View"
                                        aria-label="View"><i class="fas fa-eye"></i></a>
                                    @if (!$contact->latestReply)
                                        <a href="{{ route('leader.contacts.reply', $contact->id) }}" class="btn btn-sm btn-outline-success border-0"
                                            title="Reply" aria-label="Reply"><i class="fas fa-reply"></i></a>
                                    @endif
                                    <x-icons.action-form :route="route('leader.contacts.destroy', $contact->id)" method="DELETE" name="force-delete"
                                        title="Delete permanently" aClass="btn btn-sm btn-outline-danger border-0" icon="fas fa-trash" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">{{ $ready ? 'No messages found.' : 'The table for messages is missing from the database. Run php artisan migrate to create it.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $contacts->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Message" />
    </div>
@endsection
