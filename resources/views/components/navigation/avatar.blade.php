{{-- A person's photo, or their initials when there is none --}}
@props(['user'])

@if ($photo = $user->photoUrl())
    <img src="{{ $photo }}" width="40" height="40" alt="" class="nav-avatar">
@else
    <span class="nav-avatar" aria-hidden="true">{{ Str::upper($user->initials()) }}</span>
@endif
