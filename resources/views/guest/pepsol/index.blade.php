@extends('layouts.guest')

@push('styles')
    @vite('resources/css/pages/pepsol.css')
@endpush

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section
            :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Pepsol Page']]"
            badge="Discipleship modules"
            title="Pepsol Modules"
            subtitle="Structured lessons designed to help you grow deeper in faith, one step at a time." />

        <div class="pp-wrap pp-body pp-columns">
            <aside aria-label="Filters sidebar">
                <div class="active-filters" id="activeFilters" style="display: none;">
                    <div class="active-filters-header">
                        <span>Active Filters</span>
                        <button type="button" class="clear-all-filters" id="clearAllFilters">Clear All</button>
                    </div>
                    <div class="active-filters-list" id="activeFiltersList"></div>
                </div>

                <button type="button" class="filters-toggle" id="filtersToggle" aria-expanded="false"
                    aria-controls="filtersPanel">
                    <span><i class="fas fa-sliders-h" aria-hidden="true"></i> Filters</span>
                    <i class="fas fa-chevron-down pp-caret" aria-hidden="true"></i>
                </button>

                <div class="pp-filters" id="filtersPanel" role="search">
                    <section class="pp-filter-group" aria-label="Search lessons">
                        <label for="searchInput" class="visually-hidden">Search lessons</label>
                        <div class="pp-search">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="text" class="pp-field" id="searchInput" placeholder="Search lessons..."
                                value="{{ request('search') }}" autocomplete="off">
                            <button type="button" class="search-clear-btn" id="searchClearBtn"
                                style="display: {{ request('search') ? 'flex' : 'none' }};" aria-label="Clear search">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                            <div class="search-spinner" id="searchSpinner" style="display: none;">
                                <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
                            </div>
                        </div>
                    </section>

                    <section class="pp-filter-group" aria-label="Lesson categories">
                        <h2 class="pp-filter-title">Categories</h2>
                        <nav aria-label="Category navigation">
                            <ul>
                                <li>
                                    <a href="{{ route('pepsol.index', array_filter(array_merge(request()->only(['types', 'search', 'sort'])))) }}"
                                        class="category-link {{ !request('category') ? 'active' : '' }}"
                                        {{ !request('category') ? 'aria-current=page' : '' }} data-category="all">
                                        All Categories
                                        <span class="category-badge">{{ $names->total() }}</span>
                                    </a>
                                </li>
                                @forelse($categories ?? [] as $category)
                                    <li>
                                        <a href="{{ route('pepsol.index', array_filter(array_merge(request()->only(['types', 'search', 'sort']), ['category' => $category->id]))) }}"
                                            class="category-link {{ request('category') == $category->id ? 'active' : '' }}"
                                            {{ request('category') == $category->id ? 'aria-current=page' : '' }}
                                            data-category="{{ $category->id }}" data-label="{{ $category->name }}">
                                            {{ $category->name }}
                                            <span class="category-badge">{{ $category->pepsols_count ?? 0 }}</span>
                                        </a>
                                    </li>
                                @empty
                                    <li>No categories found</li>
                                @endforelse
                            </ul>
                        </nav>
                    </section>

                    <section class="pp-filter-group" aria-label="Filter by lesson type">
                        <h2 class="pp-filter-title">Lesson Type</h2>
                        <fieldset>
                            <legend class="visually-hidden">Select lesson types to filter</legend>
                            @forelse($types ?? [] as $type)
                                <label class="pp-check" for="type{{ $type->id }}">
                                    <input class="type-filter" type="checkbox" id="type{{ $type->id }}"
                                        value="{{ $type->id }}"
                                        {{ in_array($type->id, explode(',', request('types', ''))) ? 'checked' : '' }}>
                                    {{ $type->name }}
                                </label>
                            @empty
                                <p>No types available</p>
                            @endforelse
                        </fieldset>
                    </section>

                    <button type="button" class="pp-btn pp-btn--primary close-filters-mobile" id="closeFiltersMobile">
                        Apply Filters
                    </button>
                </div>
            </aside>

            <section aria-label="Pepsol modules listing">
                <div class="loading-overlay" id="loadingOverlay" style="display: none;">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div class="pp-toolbar">
                    <p class="results-count" aria-live="polite" aria-atomic="true">
                        Showing <span>{{ $names->count() }}</span> of <span>{{ $names->total() }}</span> modules
                    </p>
                    <div class="pp-sort">
                        <label for="sortSelect">Sort by</label>
                        <select class="pp-field" id="sortSelect">
                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                                Latest
                            </option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>
                                Title A-Z
                            </option>
                            <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>
                                Title Z-A
                            </option>
                            {{-- <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>
                                Most Popular
                            </option> --}}
                        </select>
                    </div>
                </div>

                <div class="results-grid">
                    @if (count($names ?? []) > 0)
                        <ul class="pp-grid" aria-label="Pepsol modules">
                            @foreach ($names as $name)
                                <li>
                                    <a href="{{ route('pepsol.lessons', $name) }}" class="pp-tile">
                                        <div class="pp-tile__image">
                                            <img src="{{ asset(\App\Support\PublicImage::small('Images/Pepsol/Name/' . $name->image)) }}" alt=""
                                                loading="lazy" width="400" height="250">
                                        </div>
                                        <div class="pp-tile__copy">
                                            <h2 class="pp-tile__title">{{ $name->name }}</h2>
                                            <p class="pp-tile__meta">
                                                <span>{{ $name->lessons_count }}
                                                    {{ Str::plural('lesson', $name->lessons_count) }} available</span>
                                                @if (isset($name->difficulty))
                                                    <span>{{ $name->difficulty }}</span>
                                                @endif
                                                @if (isset($name->duration))
                                                    <span>{{ $name->duration }}</span>
                                                @endif
                                            </p>
                                            <span class="pp-tile__action">
                                                View Module <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="pp-empty" role="status">
                            <i class="fas fa-book-open" aria-hidden="true"></i>
                            <h2>No modules found</h2>
                            @if (request()->filled('search'))
                                <p>
                                    We couldn't find anything matching "<strong>{{ request('search') }}</strong>".
                                    Try a different search term or clear your filters below.
                                </p>
                            @else
                                <p>
                                    No discipleship modules match the filters you've selected.
                                    Try adjusting or clearing them to see more results.
                                </p>
                            @endif
                            <a href="{{ route('pepsol.index') }}" class="pp-btn pp-btn--primary">Reset all filters</a>

                            @if (isset($suggestedModules) && count($suggestedModules) > 0)
                                <div class="pp-suggested">
                                    <h3>You might be interested in</h3>
                                    <ul>
                                        @foreach ($suggestedModules as $suggested)
                                            <li>
                                                <a href="{{ route('pepsol.lessons', $suggested) }}"
                                                    class="pp-btn pp-btn--outline">{{ $suggested->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div id="skeletonGrid" style="display: none;" aria-hidden="true">
                    <div class="pp-grid">
                        @for ($i = 0; $i < 6; $i++)
                            <div class="skeleton-card"></div>
                        @endfor
                    </div>
                </div>

                @if (isset($names) && $names->hasPages())
                    <nav aria-label="Pagination navigation">
                        <ul class="pp-pages">
                            @if ($names->onFirstPage())
                                <li class="disabled">
                                    <span aria-disabled="true"><i class="fas fa-chevron-left" aria-hidden="true"></i></span>
                                </li>
                            @else
                                <li>
                                    <a href="{{ $names->previousPageUrl() }}" rel="prev" aria-label="Previous page"><i
                                            class="fas fa-chevron-left" aria-hidden="true"></i></a>
                                </li>
                            @endif

                            @foreach ($names->getUrlRange(1, $names->lastPage()) as $page => $url)
                                <li class="{{ $page == $names->currentPage() ? 'active' : '' }}">
                                    <a href="{{ $url }}" aria-label="Page {{ $page }}"
                                        @if ($page == $names->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                                </li>
                            @endforeach

                            @if ($names->hasMorePages())
                                <li>
                                    <a href="{{ $names->nextPageUrl() }}" rel="next" aria-label="Next page"><i
                                            class="fas fa-chevron-right" aria-hidden="true"></i></a>
                                </li>
                            @else
                                <li class="disabled">
                                    <span aria-disabled="true"><i class="fas fa-chevron-right"
                                            aria-hidden="true"></i></span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                @endif
            </section>
        </div>

        <button type="button" class="scroll-top-btn" id="scrollTopBtn" aria-label="Scroll to top">
            <i class="fas fa-arrow-up" aria-hidden="true"></i>
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        window.pageData = {{ Js::from(['pepsolUrl' => route('pepsol.index')]) }};
    </script>
    <script src="{{ asset('js/pepsol/index.js') }}?v={{ @filemtime(public_path('js/pepsol/index.js')) }}"></script>
@endpush
