{{-- Needs $counts and $list, the route name of the list --}}
<nav class="staff-stats ticket-overview" aria-label="Tickets by status">
    <a href="{{ route($list) }}" @class(['staff-stat ticket-card', 'is-current' => !request()->filled('status')])>
        <span>All Tickets</span>
        <strong>{{ number_format($counts->sum()) }}</strong>
    </a>
    @foreach ($counts as $status => $total)
        <a href="{{ route($list, ['status' => $status]) }}" @class(['staff-stat ticket-card', 'is-current' => request('status') === $status])>
            <span>{{ \App\Models\IT\SupportTicket::STATUSES[$status] }}</span>
            <strong>{{ number_format($total) }}</strong>
        </a>
    @endforeach
</nav>
