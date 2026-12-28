@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Privacy Request" home="Privacy Requests" :home-route="route('pastor.privacy-requests.index')" :action="route('pastor.privacy-requests.update', $item)"
            method="PUT" submit="Save"
            note="Be sure who you are talking with before you share, change or delete anything. The steps are in docs/security/privacy-requests.md.">
            <dl class="staff-details staff-field--wide mt-0 pt-0 border-0">
                @foreach ([
                    'Number' => $item->reference,
                    'Request' => $item->typeLabel(),
                    'Name' => $item->name,
                    'Email (confirmed)' => $item->email,
                    'Account' => $item->user ? "{$item->user->name} ({$item->user->email})" : 'None, or not signed in',
                    'Received' => $item->confirmed_at?->format('F j, Y, g:i A'),
                    'Closed' => $item->closed_at?->format('F j, Y, g:i A'),
                    'Last handled by' => $item->handler?->name,
                ] as $label => $value)
                    @if ($value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
            <div class="staff-field--wide">
                <h2 class="staff-section-title">What they wrote</h2>
                <div class="staff-message">{{ $item->details }}</div>
            </div>

            <x-staff.field name="status" label="Status" :value="$item->status" :options="\App\Models\Privacy\PrivacyRequest::STATUSES" required wide />
            <x-staff.textarea name="notes" label="What was done, and how you checked who it was" :value="$item->notes" rows="5" maxlength="3000" />
        </x-staff.form-page>
    </div>
@endsection
