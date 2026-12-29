<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Requests\IT\UpdateTicketRequest;
use App\Http\Services\IT\TicketService;
use App\Models\IT\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// The tickets of everyone, for the IT team
class TicketController extends Controller
{
    public function __construct(private TicketService $tickets) {}

    public function index(Request $request)
    {
        return view('it.tickets', [
            'tickets' => $this->tickets->paginate($request),
            'counts' => $this->tickets->countByStatus(),
            'people' => $this->tickets->people(),
        ]);
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        Gate::authorize('manage', $ticket);

        return view('support.tickets.show', [
            'ticket' => $this->tickets->details($ticket, $request->user()),
            'people' => $this->tickets->people($ticket),
        ]);
    }

    public function update(UpdateTicketRequest $request, SupportTicket $ticket)
    {
        $this->tickets->update($ticket, $request->validated(), $request->user());

        return redirect()->route('it.tickets.show', $ticket)->with('success', 'Ticket Successfully Updated');
    }

    public function accept(Request $request, SupportTicket $ticket)
    {
        Gate::authorize('manage', $ticket);
        $error = $this->tickets->accept($ticket, $request->user());

        return redirect()->route('it.tickets.show', $ticket)->with($error ? 'error' : 'success', $error ?? 'The ticket is now yours');
    }
}
