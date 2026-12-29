@extends('layouts.it')

@php
    use App\Models\IT\SupportTicket;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Support Tickets" />

        @include('support.tickets.partials.overview', ['list' => 'it.tickets.index'])

        <x-white-card title="Ticket" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Number, subject or person',
            'dateFromLabel' => 'From',
            'dateToLabel' => 'To',
            'periods' => ['today' => 'Today', 'last-7' => 'Last 7 days', 'last-30' => 'Last 30 days'],
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => SupportTicket::STATUSES,
            'filter2Label' => 'Priority',
            'filter2Name' => 'priority',
            'filter2Options' => SupportTicket::PRIORITIES,
            'filter3Label' => 'Category',
            'filter3Name' => 'category',
            'filter3Options' => SupportTicket::CATEGORIES,
            'filter4Label' => 'Assigned to',
            'filter4Name' => 'assigned',
            'filter4Options' => ['nobody' => 'Nobody yet'] + $people->all(),
            'filter5Label' => 'Order',
            'filter5Empty' => 'Newest',
            'filter5Name' => 'order',
            'filter5Options' => \App\Http\Services\IT\TicketService::ORDERS,
        ]">
            <x-ui.table :rows="$tickets" item="ticket" empty="No tickets found."
                :headings="['Ticket', 'Subject', 'Category', 'Priority', 'Submitted by', 'Assigned to', 'Created', 'Updated', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($tickets as $ticket)
                    <tr>
                        <td class="ticket-number">{{ $ticket->ticket_number }}</td>
                        <td class="name ticket-subject"><a href="{{ route('it.tickets.show', $ticket) }}">{{ $ticket->subject }}</a></td>
                        <td>{{ $ticket->categoryLabel() }}</td>
                        <td>@include('support.tickets.partials.tags', ['show' => 'priority'])</td>
                        <td>{{ $ticket->creator?->name ?? 'Removed account' }}</td>
                        <td>{{ $ticket->assignee?->name ?? 'Nobody yet' }}</td>
                        <td>{{ $ticket->created_at->format('M j, Y') }}</td>
                        <td>{{ $ticket->updated_at->diffForHumans() }}</td>
                        <td>@include('support.tickets.partials.tags', ['show' => 'status'])</td>
                        <td class="staff-actions"><a href="{{ route('it.tickets.show', $ticket) }}" class="staff-btn staff-btn--link">Open</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Ticket" />
    </div>
@endsection

@include('includes.it.assets')
