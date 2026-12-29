@extends('layouts.' . strtolower(auth()->user()->roletype))

@php
    use App\Models\IT\SupportTicket;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="New Ticket" home="IT Support" :home-route="route('support.tickets.index')" :action="route('support.tickets.store')"
            submit="Send to IT" note="Tell us what happened, and what you were doing. Please do not write passwords here." enctype="multipart/form-data">
            <x-staff.field name="subject" label="Subject" placeholder="I cannot save an event" maxlength="255" wide required />
            <x-staff.field name="category" label="Kind of problem" :options="SupportTicket::CATEGORIES" required />
            <x-staff.field name="affected_module" label="Part of the website" :options="SupportTicket::MODULES" required />
            <x-staff.field name="priority" label="Priority" value="medium" :options="SupportTicket::PRIORITIES" hint="Critical is for when nobody can work." required />
            <x-staff.field name="attachment" label="Screenshot or file" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.txt,.doc,.docx" hint="Optional. Picture, PDF, Word or text file, up to 5 MB." />
            <x-staff.textarea name="description" label="What happened" rows="7" maxlength="5000" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Ticket" />
    </div>
@endsection
