@props([
    'title' => 'Information',
    'subTitle' => 'Fill in the Details',
])

<div class="staff-card__head">
    <h2>{{ $title }}</h2>
    @if ($subTitle)
        <p>{{ $subTitle }}</p>
    @endif
</div>
