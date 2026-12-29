<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Requests\IT\UpdateTicketStatusRequest;
use App\Http\Services\IT\TicketService;
use App\Models\IT\SupportTicket;

class TicketStatusController extends Controller
{
    public function __invoke(UpdateTicketStatusRequest $request, SupportTicket $ticket, TicketService $tickets)
    {
        $error = $tickets->changeStatus($ticket, $request->validated('status'), $request->validated('remarks'), $request->user());

        return back()->with($error ? 'error' : 'success', $error ?? 'Status Successfully Updated');
    }
}
