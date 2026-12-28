{{-- Shared by staff, leaders and pastors, each with their own layout --}}
@extends('layouts.' . strtolower(auth()->user()->roletype))

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="My Profile" active="Profile" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <div class="staff-profile-head">
                    <img src="{{ $user->photoUrl() ?? asset('storage/Profile/default.jpg') }}" alt="{{ $user->name }}'s profile picture">
                    <div>
                        <h2>{{ $user->name }}</h2>
                        <span class="staff-tag staff-tag--primary">{{ ucfirst(strtolower($user->roletype)) }}</span>
                    </div>
                    <a href="{{ route('profile.edit', $user->id) }}" class="staff-btn staff-btn--primary">
                        <i class="fas fa-pen"></i> Edit Profile
                    </a>
                    <a href="{{ route('security.index') }}" class="staff-btn staff-btn--plain">
                        <i class="fas fa-lock"></i> Security
                    </a>
                </div>

                <dl class="staff-details">
                    @foreach ([
                        'Email' => $user->email,
                        'Department' => $user->department?->name,
                        'Ministry' => $user->ministry?->name,
                        'Position' => $user->position?->name,
                        'Leader' => $user->leader ? $user->leader->name . ' (' . $user->leader->nickname . ')' : null,
                        'Cell group' => $user->leader?->cell_name,
                        'Member since' => $user->created_at?->format('F j, Y'),
                        'Last updated' => $user->updated_at?->format('F j, Y'),
                    ] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value ?: 'Not assigned' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <x-sweet-alert entity="Profile" />
    </div>
@endsection
