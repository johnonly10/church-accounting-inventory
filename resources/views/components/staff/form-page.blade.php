@props([
    'title',
    'home',
    'homeRoute',
    'action',
    'method' => 'POST',
    'submit' => 'Save',
    'note' => null,
    'record' => null,
])

{{-- The page around a create or edit form: heading, card, form and buttons. --}}

<x-page-title :title="$title" :home="$home" :home-route="$homeRoute" />

<div class="white_card staff-card staff-form-card mb_30">
    <div class="white_card_body">
        <form action="{{ $action }}" method="POST" {{ $attributes }}>
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            @if ($note)
                <p class="staff-form-note">{{ $note }}</p>
            @endif

            <div class="staff-form-grid">
                {{ $slot }}
            </div>

            @if ($record && ($record->creator || $record->updater))
                <p class="staff-history">
                    @if ($record->creator)
                        Added by {{ $record->creator->name }} on {{ $record->created_at->timezone('Asia/Manila')->format('M j, Y') }}.
                    @endif
                    @if ($record->updater && $record->updated_at->gt($record->created_at))
                        Last updated by {{ $record->updater->name }} on {{ $record->updated_at->timezone('Asia/Manila')->format('M j, Y') }}.
                    @endif
                </p>
            @endif

            <x-buttons.form-action :primaryTitle="$submit" :cancel-route="$homeRoute" />
        </form>
    </div>
</div>
