{{-- Needs $problems, the errors from the log --}}
<table class="table">
    <thead>
        <tr>
            <th>When</th>
            <th>Problem</th>
            <th>Page</th>
            <th>Reference</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($problems as $problem)
            <tr>
                <td class="name">{{ date('M j, Y, g:i A', $problem['at']) }}</td>
                <td><span class="ticket-wrap">{{ $problem['message'] ?: 'No message was saved' }}</span></td>
                <td>{{ $problem['page'] ?? 'Unknown' }}</td>
                <td>{{ $problem['reference'] ?? 'None' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="staff-empty">No errors in the log.</td>
            </tr>
        @endforelse
    </tbody>
</table>
