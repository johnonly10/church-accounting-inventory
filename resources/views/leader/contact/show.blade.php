@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Contact Message" home="Contacts" :home-route="route('leader.contacts.index')" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <dl class="staff-details mt-0 pt-0 border-0">
                    <div>
                        <dt>Name</dt>
                        <dd>{{ $contact->name }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $contact->email }}</dd>
                    </div>
                    <div>
                        <dt>Sent</dt>
                        <dd>{{ $contact->created_at->timezone('Asia/Manila')->format('M j, Y, g:i A') }}</dd>
                    </div>
                </dl>

                <h2 class="staff-section-title mt-4">Message</h2>
                <div class="staff-message">{{ $contact->message }}</div>

                @if ($contact->latestReply)
                    <h2 class="staff-section-title mt-4">Reply</h2>
                    <div class="staff-message">{{ $contact->latestReply->reply }}</div>
                    <small class="staff-hint">
                        {{ $contact->latestReply->user->name ?? 'Unknown' }},
                        {{ $contact->latestReply->created_at->timezone('Asia/Manila')->format('M j, Y, g:i A') }}
                    </small>
                @endif

                <div class="staff-form-actions">
                    <a href="{{ route('leader.contacts.index') }}" class="staff-btn staff-btn--plain">Back</a>
                    @if (!$contact->latestReply)
                        <a href="{{ route('leader.contacts.reply', $contact->id) }}" class="staff-btn staff-btn--primary">
                            <i class="fas fa-reply"></i> Reply
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <x-sweet-alert entity="Message" />
    </div>
@endsection
