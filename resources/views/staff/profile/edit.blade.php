{{-- Shared by staff, leaders and pastors, each with their own layout --}}
@extends('layouts.' . strtolower(auth()->user()->roletype))

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Profile" home="Profile" :home-route="route('profile.index')" :action="route('profile.update', $user->id)"
            method="PUT" submit="Save profile" enctype="multipart/form-data">
            <div class="staff-profile-head staff-field--wide">
                <img id="profile-preview" src="{{ $user->photoUrl() ?? asset('storage/Profile/default.jpg') }}"
                    alt="{{ $user->name }}'s profile picture">
                <div>
                    <label class="form-label" for="profile_image">Profile picture</label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/gif"
                        class="form-control @error('profile_image') is-invalid @enderror">
                    @error('profile_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="staff-hint">JPG, PNG or GIF, up to 2 MB.</small>
                </div>
            </div>

            <x-staff.field name="department_id" label="Department" :value="$user->department_id" :options="$departments->pluck('name', 'id')" placeholder="None" />
            <x-staff.field name="ministry_id" label="Ministry" :value="$user->ministry_id" :options="$ministries->pluck('name', 'id')" placeholder="None" />
            <x-staff.field name="position_id" label="Position" :value="$user->position_id" :options="$positions->pluck('name', 'id')" placeholder="None" />
            <x-staff.field name="leader_id" label="Leader" :value="$user->leader_id" :options="$leaders->mapWithKeys(fn($l) => [$l->id => $l->name . ' (' . $l->cell_name . ')'])" placeholder="None" />
        </x-staff.form-page>

        <x-sweet-alert entity="Profile" />
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('profile_image').addEventListener('change', function() {
            if (this.files[0]) document.getElementById('profile-preview').src = URL.createObjectURL(this.files[0]);
        });
    </script>
@endpush
