@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Give Permission" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],
            ['label' => 'Children', 'url' => route('member.posterity.index')],
            ['label' => 'Give Permission'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'children'])

            <div class="mp-main">
                @include('member.posterity.partials.notes')

                <section class="pp-card" aria-labelledby="consent-title">
                    <h2 class="pp-section-title" id="consent-title">{{ $registration->participant->name }}, {{ $registration->event->name }}</h2>
                    <p style="margin-top: 16px">{{ $statement }}</p>

                    <form action="{{ route('member.posterity.consent.store', $registration) }}" method="POST" class="mp-form" style="gap: 20px; margin-top: 24px">
                        @csrf
                        <div class="mp-field">
                            <label class="mp-check"><input type="checkbox" name="agree" value="1" required @checked(old('agree'))> I agree to this</label>
                            @error('agree')
                                <p class="mp-error">{{ $message }}</p>
                            @enderror
                        </div>
                        @foreach (['signed_name' => ['Your full name', 255, 'This counts as your signature.', 'name'], 'relationship' => ['Relationship to the child', 100, 'For example: mother, father or guardian.', 'off']] as $field => [$label, $max, $hint, $auto])
                            <div class="mp-field">
                                <label for="{{ $field }}">{{ $label }}</label>
                                <input type="text" class="pp-field" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $max }}" autocomplete="{{ $auto }}"
                                    value="{{ old($field) }}" required @error($field) aria-invalid="true" @enderror>
                                @error($field)
                                    <p class="mp-error">{{ $message }}</p>
                                @enderror
                                <p class="mp-hint">{{ $hint }}</p>
                            </div>
                        @endforeach
                        <div class="pp-actions">
                            <button type="submit" class="pp-btn pp-btn--primary">Give permission</button>
                            <a class="pp-btn pp-btn--outline" href="{{ route('member.posterity.index') }}">Later</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
