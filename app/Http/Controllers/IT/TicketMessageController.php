<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Requests\IT\StoreTicketMessageRequest;
use App\Http\Services\IT\TicketService;
use App\Models\IT\SupportTicket;
use Illuminate\Support\Arr;

class TicketMessageController extends Controller
{
    public function __invoke(StoreTicketMessageRequest $request, SupportTicket $ticket, TicketService $tickets)
    {
        $data = $request->validated();
        $error = $tickets->reply($ticket, Arr::except($data, 'attachment'), $request->file('attachment'), $request->user());

        return back()->with($error ? 'error' : 'success', $error ?? ($data['visibility'] === 'internal' ? 'Note Successfully Saved' : 'Reply Successfully Sent'));
    }
}
