@props([
    'filters' => [],
    'resultsContainerId' => 'ajax-results-container',
])

{{--
    One filter row for every list and report. It updates the results by itself (public/js/staff/filters.js).

    Keys in $filters:
      searchPlaceholder, searchName, searchValue
      dateFromLabel, dateFromName, dateFromValue, dateToLabel, dateToName, dateToValue
      filter1Label, filter1Name, filter1Value, filter1Options (also filter2 to filter4)
      keepEmptyDates: send empty dates too, for reports where no dates in the address means "this month"
--}}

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

    {{-- On phones the other filters open with this button. --}}
    <button type="button" class="staff-btn staff-btn--plain staff-filters__toggle" data-toggle-filters aria-expanded="false">
        <i class="fas fa-sliders" aria-hidden="true"></i> <span data-filter-count>Filters</span>
    </button>

    @if ($hasDates)
        <label class="staff-filters__item">
            <span>Period</span>
            <select class="form-select" data-period>
                <option value="all">All dates</option>
                <option value="this-week">This week</option>
                <option value="this-month">This month</option>
                <option value="last-month">Last month</option>
                <option value="this-year">This year</option>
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

    @foreach (range(1, 4) as $n)
        @continue(empty($filters["filter{$n}Label"]) || blank($filters["filter{$n}Options"] ?? null))

        @php
            $name = $filters["filter{$n}Name"] ?? "filter{$n}";
            $selected = (string) ($filters["filter{$n}Value"] ?? request($name));
        @endphp

        <label class="staff-filters__item">
            <span>{{ $filters["filter{$n}Label"] }}</span>
            <select name="{{ $name }}" class="form-select">
                <option value="">All</option>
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
