@props([
    'filters' => [],
    'resultsContainerId' => 'ajax-results-container',
])

{{-- Filter row for lists and reports. filters.js updates the results --}}

@php
    $searchName = $filters['searchName'] ?? 'search';
    $fromName = $filters['dateFromName'] ?? 'date_from';
    $toName = $filters['dateToName'] ?? 'date_to';
    $hasDates = !empty($filters['dateFromLabel']) && !empty($filters['dateToLabel']);
@endphp

<form method="GET" class="staff-filters" data-staff-filters data-results="{{ $resultsContainerId }}"
    @if ($filters['keepEmptyDates'] ?? false) data-keep-empty-dates @endif>

    @if (!empty($filters['searchPlaceholder']))
        <label class="staff-filters__item staff-filters__item--search">
            <span>Search</span>
            <input type="search" name="{{ $searchName }}" class="form-control" autocomplete="off"
                placeholder="{{ $filters['searchPlaceholder'] }}"
                value="{{ $filters['searchValue'] ?? request($searchName) }}">
        </label>
    @endif

    <button type="button" class="staff-btn staff-btn--plain staff-filters__toggle" data-toggle-filters aria-expanded="false">
        <i class="fas fa-sliders" aria-hidden="true"></i> <span data-filter-count>Filters</span>
    </button>

    @if ($hasDates)
        <label class="staff-filters__item">
            <span>Period</span>
            <select class="form-select" data-period>
                <option value="all">All dates</option>
                @foreach ($filters['periods'] ?? ['this-week' => 'This week', 'this-month' => 'This month', 'last-month' => 'Last month', 'this-year' => 'This year'] as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
                <option value="custom" hidden>Custom dates</option>
            </select>
        </label>
    @endif

    @if (!empty($filters['dateFromLabel']))
        <label class="staff-filters__item">
            <span>{{ $filters['dateFromLabel'] }}</span>
            <input type="date" name="{{ $fromName }}" class="form-control" data-date="from"
                value="{{ $filters['dateFromValue'] ?? request($fromName) }}">
        </label>
    @endif

    @if (!empty($filters['dateToLabel']))
        <label class="staff-filters__item">
            <span>{{ $filters['dateToLabel'] }}</span>
            <input type="date" name="{{ $toName }}" class="form-control" data-date="to"
                value="{{ $filters['dateToValue'] ?? request($toName) }}">
        </label>
    @endif

    @foreach (range(1, 5) as $n)
        @continue(empty($filters["filter{$n}Label"]) || blank($filters["filter{$n}Options"] ?? null))

        @php
            $name = $filters["filter{$n}Name"] ?? "filter{$n}";
            $selected = (string) ($filters["filter{$n}Value"] ?? request($name));
        @endphp

        <label class="staff-filters__item">
            <span>{{ $filters["filter{$n}Label"] }}</span>
            <select name="{{ $name }}" class="form-select">
                <option value="">{{ $filters["filter{$n}Empty"] ?? 'All' }}</option>
                @foreach ($filters["filter{$n}Options"] as $key => $label)
                    <option value="{{ $key }}" @selected($selected === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    @endforeach

    <button type="button" class="staff-btn staff-btn--link" data-clear hidden>
        <i class="fas fa-xmark"></i> Clear
    </button>

    <p class="staff-filters__error" data-date-error role="alert" hidden>The From date must be before the To date.</p>
</form>

@once
    @push('scripts')
        <script src="{{ asset('js/staff/filters.js') }}?v={{ @filemtime(public_path('js/staff/filters.js')) }}"></script>
    @endpush
@endonce
