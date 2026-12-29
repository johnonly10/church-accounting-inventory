<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Requests\IT\StoreTicketRequest;
use App\Http\Services\IT\TicketService;
use App\Models\IT\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

// The tickets that a leader or admin reported to IT
class SupportTicketController extends Controller
{
    public function __construct(private TicketService $tickets) {}

    public function index(Request $request)
    {
        return view('support.tickets.index', [
            'tickets' => $this->tickets->paginate($request, $request->user()),
            'counts' => $this->tickets->countByStatus($request->user()),
        ]);
    }

    public function create()
    {
        return view('support.tickets.create');
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->tickets->create($request->user(), Arr::except($request->validated(), 'attachment'), $request->file('attachment'));

        return redirect()->route('support.tickets.show', $ticket)->with('success', "Ticket {$ticket->ticket_number} was sent to IT");
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        Gate::authorize('view', $ticket);

        return view('support.tickets.show', ['ticket' => $this->tickets->details($ticket, $request->user())]);
    }
}
