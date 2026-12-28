@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Edit Profile" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],
            ['label' => 'Edit Profile'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'edit'])

            <div class="mp-main">
                @if ($errors->any())
                    <div class="pp-note pp-note--amber" role="alert">
                        <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                        <div>Your changes were not saved. Please check the fields marked below.</div>
                    </div>
                @endif

                <form action="{{ route('member.profiles.update', $user->id) }}" method="POST" enctype="multipart/form-data"
                    class="pp-card mp-form" id="profileForm">
                    @csrf
                    @method('PUT')

                    <section aria-labelledby="photo-title">
                        <h2 class="pp-section-title" id="photo-title">Photo</h2>
                        <div class="mp-photo">
                            <div id="photoPreview">@include('member.profile.partials.avatar')</div>
                            <div class="mp-photo__copy">
                                <div class="mp-photo__buttons">
                                    <input type="file" class="mp-file" name="profile_image" id="profile_image"
                                        accept="image/jpeg,image/png,image/gif,image/webp"
                                        aria-describedby="photo-hint">
                                    <label for="profile_image" class="pp-btn pp-btn--outline">Choose photo</label>
                                    @if ($user->path)
                                        <button type="button" class="pp-btn pp-btn--quiet" id="removePhoto">Remove
                                            photo</button>
                                    @endif
                                </div>
                                <input type="hidden" name="remove_image" id="remove_image" value="0">
                                <p class="mp-hint" id="photo-hint" role="status">JPG, PNG, GIF or WebP. Large photos are made smaller for you.</p>
                                @error('profile_image')
                                    <p class="mp-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section aria-labelledby="about-title">
                        <h2 class="pp-section-title" id="about-title">About you</h2>
                        <div class="mp-fields">
                            <div class="mp-field">
                                <label for="name">Full name</label>
                                <input type="text" class="pp-field" id="name" name="name" maxlength="255"
                                    autocomplete="name" value="{{ old('name', $user->name) }}" required
                                    @error('name') aria-invalid="true" @enderror>
                                @error('name')
                                    <p class="mp-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mp-field">
                                <label for="email">Email</label>
                                <input type="email" class="pp-field" id="email" value="{{ $user->email }}" readonly
                                    aria-describedby="email-hint">
                                <p class="mp-hint" id="email-hint">You sign in with this email, so it cannot be changed here.</p>
                            </div>
                        </div>
                    </section>

                    <section aria-labelledby="church-title">
                        <h2 class="pp-section-title" id="church-title">Church details</h2>
                        <div class="mp-fields">
                            @foreach ($choices as $field => [$label, $options])
                                <div class="mp-field">
                                    <label for="{{ $field }}">{{ $label }}</label>
                                    <select class="pp-field" id="{{ $field }}" name="{{ $field }}"
                                        @error($field) aria-invalid="true" @enderror>
                                        <option value="">Not set</option>
                                        @foreach ($options as $id => $name)
                                            <option value="{{ $id }}" @selected(old($field, $user->$field) == $id)>
                                                {{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error($field)
                                        <p class="mp-error">{{ $message }}</p>
                                    @enderror
                                    @if ($field === 'ministry_id')
                                        <p class="mp-hint">Some ministries are joined with an application. <a href="{{ route('member.profiles.index', ['tab' => 'ministry']) }}">See the ministries</a>.</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div class="pp-actions mp-save">
                        <button type="submit" class="pp-btn pp-btn--primary">Save changes</button>
                        <a href="{{ route('member.profiles.index') }}" class="pp-btn pp-btn--quiet">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const input = document.getElementById('profile_image');
            const preview = document.getElementById('photoPreview');
            const removeField = document.getElementById('remove_image');
            const removeButton = document.getElementById('removePhoto');
            const hint = document.getElementById('photo-hint');
            const save = document.querySelector('#profileForm [type="submit"]');
            const LONGEST_SIDE = 800;
            const MAX_BYTES = 2 * 1024 * 1024;

            // Phone photos are often over the 2 MB limit, so send a smaller copy.
            async function shrink(file) {
                if (file.type === 'image/gif' && file.size <= MAX_BYTES) return file;

                const picture = await createImageBitmap(file);
                const scale = Math.min(1, LONGEST_SIDE / Math.max(picture.width, picture.height));
                if (scale === 1 && file.size <= MAX_BYTES) return file;

                const canvas = document.createElement('canvas');
                canvas.width = Math.round(picture.width * scale);
                canvas.height = Math.round(picture.height * scale);
                const context = canvas.getContext('2d');
                context.fillStyle = '#fff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(picture, 0, 0, canvas.width, canvas.height);

                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', .88));
                return new File([blob], 'photo.jpg', {
                    type: 'image/jpeg'
                });
            }

            input.addEventListener('change', async function() {
                const file = input.files[0];
                if (!file) return;

                save.disabled = true;
                try {
                    const small = await shrink(file);
                    if (small !== file) {
                        const list = new DataTransfer();
                        list.items.add(small);
                        input.files = list.files;
                    }

                    const image = new Image();
                    image.className = 'mp-avatar';
                    image.alt = '';
                    image.src = URL.createObjectURL(small);
                    preview.replaceChildren(image);
                    removeField.value = '0';
                    if (removeButton) removeButton.hidden = false;
                    hint.textContent = 'This is your new photo. Save changes to keep it.';
                } catch (error) {
                    input.value = '';
                    hint.textContent = 'This file could not be opened as a photo. Choose a JPG, PNG, GIF or WebP.';
                }
                save.disabled = false;
            });

            if (removeButton) {
                removeButton.addEventListener('click', function() {
                    const initials = document.createElement('span');
                    initials.className = 'mp-avatar';
                    initials.textContent = @json(Str::upper($user->initials()));
                    preview.replaceChildren(initials);
                    input.value = '';
                    removeField.value = '1';
                    removeButton.hidden = true;
                    hint.textContent = 'Your photo will be removed when you save changes.';
                });
            }
        })();
    </script>
@endpush
