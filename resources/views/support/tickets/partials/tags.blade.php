{{-- Needs $ticket and $show, 'status' or 'priority' --}}
<span class="staff-tag ticket-{{ $show }}--{{ $ticket->$show }}">{{ $show === 'status' ? $ticket->statusLabel() : $ticket->priorityLabel() }}</span>
