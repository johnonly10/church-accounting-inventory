@extends('layouts.' . strtolower(auth()->user()->roletype))

@php
    use App\Models\IT\SupportTicket;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="IT Support" />

        @include('support.tickets.partials.overview', ['list' => 'support.tickets.index'])

        <x-white-card title="Ticket" :create-route="route('support.tickets.create')" createLabel="New" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Number or subject',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => SupportTicket::STATUSES,
            'filter2Label' => 'Priority',
            'filter2Name' => 'priority',
            'filter2Options' => SupportTicket::PRIORITIES,
            'filter3Label' => 'Order',
            'filter3Empty' => 'Newest',
            'filter3Name' => 'order',
            'filter3Options' => \App\Http\Services\IT\TicketService::ORDERS,
        ]">
            <x-ui.table :rows="$tickets" item="ticket" empty="No tickets here. Is something on the website not working? Send IT a new ticket."
                :headings="['Ticket', 'Subject', 'Priority', 'Assigned to', 'Created', 'Updated', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($tickets as $ticket)
                    <tr>
                        <td class="ticket-number">{{ $ticket->ticket_number }}</td>
                        <td class="name ticket-subject"><a href="{{ route('support.tickets.show', $ticket) }}">{{ $ticket->subject }}</a></td>
                        <td>@include('support.tickets.partials.tags', ['show' => 'priority'])</td>
                        <td>{{ $ticket->assignee?->name ?? 'Nobody yet' }}</td>
                        <td>{{ $ticket->created_at->format('M j, Y') }}</td>
                        <td>{{ $ticket->updated_at->diffForHumans() }}</td>
                        <td>@include('support.tickets.partials.tags', ['show' => 'status'])</td>
                        <td class="staff-actions"><a href="{{ route('support.tickets.show', $ticket) }}" class="staff-btn staff-btn--link">Open</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Ticket" />
    </div>
@endsection

@include('includes.it.assets')
