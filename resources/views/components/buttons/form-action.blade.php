@props([
    'cancelTitle' => 'Cancel',
    'cancelRoute' => null,
    'cancelIcon' => 'fas fa-times',

    'primaryTitle' => 'Save',
    'primaryIcon' => 'fas fa-check',
    'primaryColor' => null,
    'primaryButton' => 'staff-btn staff-btn--primary',
    'primaryId' => null,
    'primaryDisabled' => false,
])

<div class="staff-form-actions">
    <a href="{{ $cancelRoute ?? url()->previous() }}" class="staff-btn staff-btn--plain">{{ $cancelTitle }}</a>
    <button type="submit" class="{{ $primaryButton }}" @if ($primaryId) id="{{ $primaryId }}" @endif
        @if ($primaryColor) style="{{ $primaryColor }}" @endif @disabled($primaryDisabled)>
        <i class="{{ $primaryIcon }}"></i> {{ trim($primaryTitle) }}
    </button>
</div>
