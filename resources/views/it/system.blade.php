@extends('layouts.it')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="System Monitoring" />

        @include('it.partials.health')

        <section class="white_card staff-card mb_30">
            <x-white-card-header title="Recent errors" subTitle="Newest first. When someone sends you a reference from an error page, look for it here. Emails and passwords are left out." />
            <div class="white_card_body">
                @include('it.partials.errors', ['problems' => $errorLog])
            </div>
        </section>

        <x-sweet-alert entity="System" />
    </div>
@endsection

@include('includes.it.assets')
