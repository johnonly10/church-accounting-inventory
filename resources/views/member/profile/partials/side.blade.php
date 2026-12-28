{{-- Who is signed in, and the links between the profile pages. Needs $user and $current. --}}
@php
    $links = [
        'overview' => ['Overview', 'fa-user', route('member.profiles.index')],
        'lessons' => ['Lessons', 'fa-book-open', route('member.profiles.index', ['tab' => 'lessons'])],
        'quizzes' => ['Quizzes', 'fa-circle-question', route('member.profiles.index', ['tab' => 'quizzes'])],
        'certificates' => ['Certificates', 'fa-file-alt', route('member.profiles.index', ['tab' => 'certificates'])],
        'events' => ['Events', 'fa-users', route('member.profiles.index', ['tab' => 'events'])],
        'ministry' => ['Ministry', 'fa-heart', route('member.profiles.index', ['tab' => 'ministry'])],
        'children' => ['Children', 'fa-child', route('member.posterity.index')],
        'edit' => ['Edit', 'fa-pen', route('member.profiles.edit', $user->id)],
        'password' => ['Password', 'fa-lock', route('member.profiles.index', ['tab' => 'password'])],
    ];
@endphp

<aside class="mp-side">
    <div class="mp-person">
        @include('member.profile.partials.avatar')
        <div class="mp-person__copy">
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <nav class="mp-nav" aria-label="My account">
        @foreach ($links as $key => [$label, $icon, $url])
            <a href="{{ $url }}" @if ($current === $key) aria-current="page" @endif>
                <i class="fas {{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="mp-signout">
        @csrf
        <button type="submit" class="pp-btn pp-btn--quiet pp-btn--block">
            <i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign out
        </button>
    </form>
</aside>
