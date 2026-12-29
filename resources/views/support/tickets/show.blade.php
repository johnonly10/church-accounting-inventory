{{-- Used by IT and by the person who reported the ticket --}}
@extends('layouts.' . strtolower(auth()->user()->roletype))

@php
    use App\Models\IT\SupportTicket;

    $isIt = auth()->user()->can('tickets.manage');
    $area = $isIt ? 'it' : 'support';
    $next = $ticket->nextStatuses(auth()->user());
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$ticket->subject" :active="$ticket->ticket_number" :home="$isIt ? 'Support Tickets' : 'IT Support'" :home-route="route($area . '.tickets.index')" />

        <div class="staff-columns staff-columns--main ticket-page">
            <div>
                <section class="white_card staff-card staff-form-card mb_20">
                    <div class="white_card_body">
                        <div class="staff-report-bar flex-wrap">
                            <p>
                                <strong>{{ $ticket->ticket_number }}</strong>
                                @include('support.tickets.partials.tags', ['show' => 'status'])
                                @include('support.tickets.partials.tags', ['show' => 'priority'])
                            </p>
                            @if ($isIt && !$ticket->assigned_to)
                                <form action="{{ route('it.tickets.accept', $ticket) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-hand"></i> Take this ticket</button>
                                </form>
                            @endif
                        </div>
                        <p class="staff-message">{{ $ticket->description }}</p>
                        @include('support.tickets.partials.files', ['files' => $ticket->attachments])
                        <dl class="staff-details">
                            @foreach ([
                                'Reported by' => $ticket->creator ? "{$ticket->creator->name} ({$ticket->creator->roleLabel()})" : 'Removed account',
                                'Assigned to' => $ticket->assignee?->name ?? 'Nobody yet',
                                'Kind of problem' => $ticket->categoryLabel(),
                                'Part of the website' => $ticket->moduleLabel(),
                                'Created' => $ticket->created_at->format('M j, Y, g:i A'),
                                'Resolved' => $ticket->resolved_at?->format('M j, Y, g:i A') ?? 'Not yet',
                            ] as $label => $value)
                                <div>
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </section>

                <section class="white_card staff-card staff-form-card mb_20">
                    <x-white-card-header title="Conversation" subTitle="" />
                    <div class="white_card_body">
                        @forelse ($ticket->messages as $message)
                            <article @class(['ticket-message', 'is-mine' => $message->sender_id === auth()->id(), 'is-internal' => $message->isInternal()])>
                                <header>
                                    <strong>{{ $message->sender?->name ?? 'Removed account' }}</strong>
                                    @if ($message->sender)
                                        <span class="staff-tag">{{ $message->sender->roleLabel() }}</span>
                                    @endif
                                    @if ($message->isInternal())
                                        <span class="staff-tag staff-tag--warn">Internal note, only for IT</span>
                                    @endif
                                    <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('M j, Y, g:i A') }}</time>
                                </header>
                                <p>{{ $message->message }}</p>
                                @include('support.tickets.partials.files', ['files' => $message->attachments])
                            </article>
                        @empty
                            <p class="staff-empty">No messages yet.</p>
                        @endforelse

                        @can('reply', $ticket)
                            <form action="{{ route($area . '.tickets.messages', $ticket) }}" method="POST" enctype="multipart/form-data" class="ticket-reply">
                                @csrf
                                <div class="staff-form-grid">
                                    <x-staff.textarea name="message" label="Write a reply" rows="4" maxlength="5000" required />
                                    @if ($isIt)
                                        <x-staff.field name="visibility" label="Who can read it" value="public" :options="['public' => 'IT and ' . ($ticket->creator?->name ?? 'the reporter'), 'internal' => 'Internal note, only for IT']" required />
                                    @endif
                                    <x-staff.field name="attachment" label="Screenshot or file" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.txt,.doc,.docx" hint="Optional, up to 5 MB." />
                                </div>
                                <div class="staff-form-actions">
                                    <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-paper-plane"></i> Send</button>
                                </div>
                            </form>
                        @else
                            <p class="staff-form-note mt-3 mb-0">This ticket is closed. Open it again to write a reply.</p>
                        @endcan
                    </div>
                </section>
            </div>

            <div>
                @if ($next)
                    <section class="white_card staff-card staff-form-card mb_20">
                        <x-white-card-header :title="$isIt ? 'Status' : 'Is it fixed?'" :subTitle="$isIt ? '' : 'Tell IT if the problem is gone.'" />
                        <div class="white_card_body">
                            <form action="{{ route($area . '.tickets.status', $ticket) }}" method="POST" data-ask-before="resolved closed open">
                                @csrf
                                @method('PUT')
                                @php
                                    $labels = $isIt
                                        ? ['open' => 'Open again'] + SupportTicket::STATUSES
                                        : ['closed' => 'Yes, close the ticket', 'open' => $ticket->status === 'closed' ? 'The problem is back' : 'No, open it again'];
                                @endphp
                                <x-staff.field name="status" :label="$isIt ? 'Move to' : 'Your answer'" :options="Arr::only($labels, $next)" required />
                                <div class="mt-3">
                                    <x-staff.textarea name="remarks" label="Note" rows="3" maxlength="1000" />
                                    @if ($isIt)
                                        <small class="staff-hint">The person who reported it can read this note. For "Waiting for Response", write what you need to know.</small>
                                    @endif
                                </div>
                                <button type="submit" class="staff-btn staff-btn--primary mt-3"><i class="fas fa-check"></i> Save</button>
                            </form>
                        </div>
                    </section>
                @endif

                @if ($isIt)
                    <section class="white_card staff-card staff-form-card mb_20">
                        <x-white-card-header title="Assign" subTitle="The person gets an email." />
                        <div class="white_card_body">
                            <form action="{{ route('it.tickets.update', $ticket) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <x-staff.field name="assigned_to" label="Assigned to" :value="$ticket->assigned_to" :options="$people" placeholder="Nobody" />
                                <div class="mt-3">
                                    <x-staff.field name="priority" label="Priority" :value="$ticket->priority" :options="SupportTicket::PRIORITIES" required />
                                </div>
                                <button type="submit" class="staff-btn staff-btn--primary mt-3"><i class="fas fa-check"></i> Save</button>
                            </form>
                        </div>
                    </section>
                @endif

                <section class="white_card staff-card staff-form-card mb_30">
                    <x-white-card-header title="History" subTitle="" />
                    <div class="white_card_body">
                        <ol class="ticket-history">
                            @foreach ($ticket->histories as $history)
                                <li>
                                    <strong>{{ $history->label() }}</strong>
                                    @if ($history->remarks)
                                        <p>{{ $history->remarks }}</p>
                                    @endif
                                    <small class="staff-hint">{{ $history->person?->name ?? 'Removed account' }}, {{ $history->created_at->format('M j, Y, g:i A') }}</small>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            </div>
        </div>

        <x-sweet-alert entity="Ticket" />
    </div>
@endsection

@include('includes.it.assets')
