@props([
    'dashboard' => null,
    'title' => '',
    'active' => null,
    'home' => null,
    'homeRoute' => null,
])

@php
    $dashboard ??= match (auth()->user()->roletype ?? null) {
        'STAFF' => route('staff.index'),
        'LEADER' => route('leader.dashboard.index'),
        default => route('home'),
    };
@endphp

{{-- Browser tab title --}}
@push('page-title')
{{ trim($title) }} | @endpush

<div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
    <h1 class="staff-page-title">{{ trim($title) }}</h1>

    <nav aria-label="Breadcrumb">
        <ol class="breadcrumb page_bradcam mb-0">
            <li class="breadcrumb-item"><a href="{{ $dashboard }}">Dashboard</a></li>

            @if (!empty($home) && !empty($homeRoute))
                <li class="breadcrumb-item"><a href="{{ $homeRoute }}">{{ trim($home) }}</a></li>
            @endif

            <li class="breadcrumb-item active" aria-current="page">{{ trim($active ?? $title) }}</li>
        </ol>
    </nav>
</div>
