{{-- The member's photo, or their initials when there is none. --}}
@if ($user->photoUrl())
    <img src="{{ $user->photoUrl() }}" alt="" class="mp-avatar" data-avatar>
@else
    <span class="mp-avatar" data-avatar aria-hidden="true">{{ Str::upper($user->initials()) }}</span>
@endif
