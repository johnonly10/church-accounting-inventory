{{--
    Page links that are always there, also with one page, and on a phone too.

    rows  the paginator
    item  what is counted, like 'application'
--}}
@props(['rows', 'item' => 'result'])

@php
    $last = $rows->lastPage();
    $current = $rows->currentPage();
    // The first, the last, and the ones next to the current page.
    $pages = collect([1, $current - 1, $current, $current + 1, $last])->filter(fn($page) => $page >= 1 && $page <= $last)->unique()->sort()->values();
@endphp

<nav class="staff-pager" aria-label="Pages">
    <p>
        @if ($rows->isEmpty())
            0 {{ Str::plural($item, 0) }}
        @else
            Showing {{ number_format($rows->firstItem()) }} to {{ number_format($rows->lastItem()) }} of {{ number_format($rows->total()) }} {{ Str::plural($item, $rows->total()) }}
        @endif
    </p>
    <ul class="pagination">
        <li @class(['page-item', 'disabled' => $rows->onFirstPage()])>
            @if ($rows->onFirstPage())
                <span class="page-link">Previous</span>
            @else
                <a class="page-link" href="{{ $rows->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
        </li>
        @foreach ($pages as $i => $page)
            @if ($i > 0 && $page - $pages[$i - 1] > 1)
                <li class="page-item disabled" aria-hidden="true"><span class="page-link">...</span></li>
            @endif
            @if ($page === $current)
                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $rows->url($page) }}" aria-label="Page {{ $page }}">{{ $page }}</a></li>
            @endif
        @endforeach
        <li @class(['page-item', 'disabled' => !$rows->hasMorePages()])>
            @if ($rows->hasMorePages())
                <a class="page-link" href="{{ $rows->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span class="page-link">Next</span>
            @endif
        </li>
    </ul>
</nav>
