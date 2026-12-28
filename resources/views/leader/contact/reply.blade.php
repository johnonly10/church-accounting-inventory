@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Reply to Contact" home="Contacts" :home-route="route('leader.contacts.index')" />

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

                <form action="{{ route('leader.contacts.send-reply', $contact->id) }}" method="POST" class="mt-4">
                    @csrf
                    <label class="form-label" for="reply_message">Your reply <span class="text-danger" aria-hidden="true">*</span></label>
                    <textarea class="form-control @error('reply_message') is-invalid @enderror" id="reply_message" name="reply_message"
                        rows="6" minlength="10" maxlength="5000" placeholder="Type your reply here..." required>{{ old('reply_message') }}</textarea>
                    @error('reply_message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <x-buttons.form-action primaryTitle="Send Reply" primaryId="sendReplyBtn" primaryIcon="fas fa-paper-plane"
                        :cancel-route="route('leader.contacts.index')" />
                </form>
            </div>
        </div>

        <x-sweet-alert entity="Message" />
    </div>
@endsection
