@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Register a Child" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],
            ['label' => 'Children', 'url' => route('member.posterity.index')],
            ['label' => 'Register a Child'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'children'])

            <div class="mp-main">
                @include('member.posterity.partials.notes')

                <section class="pp-card" aria-labelledby="register-title">
                    <h2 class="pp-section-title" id="register-title">{{ $event->name }}</h2>
                    <p style="margin-top: 8px">{{ $event->schedule() }}<br>{{ $event->location }}. {{ $event->ageLabel() }}.</p>
                    @if ($event->description)
                        <p style="margin-top: 12px; white-space: pre-line">{{ $event->description }}</p>
                    @endif

                    <form action="{{ route('member.posterity.store', $event) }}" method="POST" class="mp-form" style="gap: 20px; margin-top: 24px">
                        @csrf
                        @if ($children->isNotEmpty())
                            <div class="mp-field">
                                <label for="participant_id">Child</label>
                                <select class="pp-field" id="participant_id" name="participant_id" @error('participant_id') aria-invalid="true" @enderror>
                                    @foreach ($children as $child)
                                        <option value="{{ $child->id }}" @selected(old('participant_id', $children->first()->id) == $child->id)>{{ $child->name }}</option>
                                    @endforeach
                                    <option value="" @selected(session()->hasOldInput() && !old('participant_id'))>Another child</option>
                                </select>
                                @error('participant_id')
                                    <p class="mp-error">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                        <div id="new-child" style="display: grid; gap: 20px">
                            @include('member.posterity.partials.child-fields', ['child' => null, 'required' => $children->isEmpty()])
                        </div>
                        <div class="pp-actions">
                            <button type="submit" class="pp-btn pp-btn--primary">Register</button>
                            <a class="pp-btn pp-btn--outline" href="{{ route('member.posterity.index') }}">Back</a>
                        </div>
                    </form>
                    @if ($children->isNotEmpty())
                        <script>
                            // The details are only for a child who is not in the list yet.
                            (function () {
                                var select = document.getElementById('participant_id');
                                var details = document.getElementById('new-child');
                                function show() {
                                    details.style.display = select.value ? 'none' : 'grid';
                                }
                                select.addEventListener('change', show);
                                show();
                            })();
                        </script>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
