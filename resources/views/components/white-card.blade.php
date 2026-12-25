@props([
    'title' => null,
    'createRoute' => null,
    'archiveRoute' => null,
    'createLabel' => 'Add',
    'archiveLabel' => 'Archived',
    'homeRoute' => null,
    'homeLabel' => '',
    'showFilters' => false,
    'filterProps' => [],
])

<div {{ $attributes->merge(['class' => 'white_card staff-card mb_30']) }}>
    @if ($showFilters || $createRoute || $homeRoute || $archiveRoute)
        <div class="staff-card__bar">
            @if ($showFilters)
                <x-white-card-filters :filters="$filterProps" resultsContainerId="ajax-results-container" />
            @endif

            <div class="staff-card__buttons">
                @if ($homeRoute)
                    <a href="{{ $homeRoute }}" class="staff-btn staff-btn--plain">
                        <i class="fas fa-arrow-left"></i> {{ trim($homeLabel . ' ' . trim($title)) }}
                    </a>
                @endif
                @if ($archiveRoute)
                    <a href="{{ $archiveRoute }}" class="staff-btn staff-btn--plain">
                        <i class="fas fa-archive"></i> {{ $archiveLabel }}
                    </a>
                @endif
                @if ($createRoute)
                    <a href="{{ $createRoute }}" class="staff-btn staff-btn--primary">
                        <i class="fas fa-plus"></i> {{ $createLabel }} {{ trim($title) }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    <div class="white_card_body">
        {{ $slot }}
    </div>
</div>
