@extends('layouts.member')

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section title="Edit Child" :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'My Account', 'url' => route('member.profiles.index')],
            ['label' => 'Children', 'url' => route('member.posterity.index')],
            ['label' => 'Edit Child'],
        ]" />

        <div class="pp-wrap pp-body mp-layout">
            @include('member.profile.partials.side', ['current' => 'children'])

            <div class="mp-main">
                @include('member.posterity.partials.notes')

                <section class="pp-card" aria-labelledby="child-title">
                    <h2 class="pp-section-title" id="child-title">{{ $child->name }}</h2>
                    <form action="{{ route('member.posterity.children.update', $child) }}" method="POST" class="mp-form" style="gap: 20px; margin-top: 24px">
                        @csrf
                        @method('PUT')
                        @include('member.posterity.partials.child-fields', ['required' => true])
                        <div class="pp-actions">
                            <button type="submit" class="pp-btn pp-btn--primary">Save</button>
                            <a class="pp-btn pp-btn--outline" href="{{ route('member.posterity.index') }}">Cancel</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
