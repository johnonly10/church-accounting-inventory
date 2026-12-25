@extends('layouts.guest')

@push('styles')
    @include('guest.pepsol.partials.assets')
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
                                            <img src="{{ asset('Images/Pepsol/Name/' . $name->image) }}" alt=""
                                                loading="lazy" width="400" height="250">
                                        </div>
                                        <div class="pp-tile__copy">
                                            <span class="pp-tile__kicker">{{ $name->code ?? 'Module' }}</span>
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
        document.addEventListener('DOMContentLoaded', function() {
            const scrollTopBtn = document.getElementById('scrollTopBtn');
            if (scrollTopBtn) {
                const handleScroll = () => {
                    if (window.scrollY > 500) {
                        scrollTopBtn.classList.add('visible');
                    } else {
                        scrollTopBtn.classList.remove('visible');
                    }
                };

                window.addEventListener('scroll', handleScroll, {
                    passive: true
                });

                scrollTopBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            const filtersToggle = document.getElementById('filtersToggle');
            const filtersPanel = document.getElementById('filtersPanel');
            const closeFiltersMobile = document.getElementById('closeFiltersMobile');

            if (filtersToggle && filtersPanel) {
                filtersToggle.addEventListener('click', function() {
                    const isOpen = !filtersPanel.classList.contains('open');
                    filtersPanel.classList.toggle('open');
                    filtersToggle.setAttribute('aria-expanded', isOpen);

                    if (isOpen && window.innerWidth <= 991.98) {
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                });

                if (closeFiltersMobile) {
                    closeFiltersMobile.addEventListener('click', function() {
                        filtersPanel.classList.remove('open');
                        filtersToggle.setAttribute('aria-expanded', 'false');
                        document.body.style.overflow = '';
                    });
                }

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && filtersPanel.classList.contains('open') && window
                        .innerWidth <= 991.98) {
                        filtersPanel.classList.remove('open');
                        filtersToggle.setAttribute('aria-expanded', 'false');
                        document.body.style.overflow = '';
                        filtersToggle.focus();
                    }
                });
            }

            function updateActiveFilters() {
                const activeFiltersList = document.getElementById('activeFiltersList');
                const activeFiltersContainer = document.getElementById('activeFilters');

                if (!activeFiltersList || !activeFiltersContainer) return;

                const chips = [];
                const searchTerm = document.getElementById('searchInput')?.value;
                const checkedTypes = Array.from(document.querySelectorAll('.type-filter:checked'));
                const activeCategory = document.querySelector('.category-link.active');

                if (searchTerm) {
                    chips.push({
                        label: `Search: ${searchTerm}`,
                        clearId: 'search'
                    });
                }

                if (activeCategory && activeCategory.dataset.category !== 'all') {
                    chips.push({
                        label: `Category: ${activeCategory.dataset.label}`,
                        clearId: 'category'
                    });
                }

                checkedTypes.forEach(checkbox => {
                    const label = document.querySelector(`label[for="${checkbox.id}"]`);
                    if (label) {
                        chips.push({
                            label: label.textContent.trim(),
                            clearId: `type${checkbox.value}`
                        });
                    }
                });

                if (chips.length > 0) {
                    activeFiltersContainer.style.display = 'block';
                    // Built as text nodes: the search term comes from the URL and must not run as HTML
                    activeFiltersList.replaceChildren(...chips.map(chip => {
                        const item = document.createElement('span');
                        item.className = 'filter-chip';
                        item.append(chip.label);

                        const button = document.createElement('button');
                        button.type = 'button';
                        button.dataset.clear = chip.clearId;
                        button.setAttribute('aria-label', `Remove ${chip.label} filter`);
                        button.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';
                        item.append(button);

                        return item;
                    }));

                    document.querySelectorAll('.filter-chip button').forEach(button => {
                        button.addEventListener('click', function() {
                            const clearId = this.dataset.clear;
                            if (clearId === 'search') {
                                document.getElementById('searchInput').value = '';
                                document.getElementById('searchClearBtn').style.display = 'none';
                                navigateWithParams({
                                    search: null
                                });
                            } else if (clearId === 'category') {
                                navigateToUrl(document.querySelector(
                                    '.category-link[data-category="all"]').href);
                            } else if (clearId.startsWith('type')) {
                                const typeId = clearId.replace('type', '');
                                const checkbox = document.getElementById(`type${typeId}`);
                                if (checkbox) {
                                    checkbox.checked = false;
                                    updateTypeFilters();
                                }
                            }
                        });
                    });

                    document.getElementById('clearAllFilters').onclick = function() {
                        window.location.href = '{{ route('pepsol.index') }}';
                    };
                } else {
                    activeFiltersContainer.style.display = 'none';
                }
            }

            function showLoading() {
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'flex';
                }
            }

            function hideLoading() {
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'none';
                }
            }

            function navigateWithParams(params) {
                showLoading();
                const currentUrl = new URL(window.location.href);

                Object.keys(params).forEach(key => {
                    if (params[key] === null || params[key] === '') {
                        currentUrl.searchParams.delete(key);
                    } else {
                        currentUrl.searchParams.set(key, params[key]);
                    }
                });

                currentUrl.searchParams.delete('page');

                const resultsGrid = document.querySelector('.results-grid');
                const skeletonGrid = document.getElementById('skeletonGrid');
                if (resultsGrid && skeletonGrid) {
                    resultsGrid.style.display = 'none';
                    skeletonGrid.style.display = 'block';
                }

                window.location.href = currentUrl.toString();
            }

            function navigateToUrl(url) {
                showLoading();
                const resultsGrid = document.querySelector('.results-grid');
                const skeletonGrid = document.getElementById('skeletonGrid');
                if (resultsGrid && skeletonGrid) {
                    resultsGrid.style.display = 'none';
                    skeletonGrid.style.display = 'block';
                }
                window.location.href = url;
            }

            function updateTypeFilters() {
                const checkedTypes = Array.from(document.querySelectorAll('.type-filter:checked'))
                    .map(cb => cb.value);

                navigateWithParams({
                    types: checkedTypes.length > 0 ? checkedTypes.join(',') : null
                });
            }

            const searchInput = document.getElementById('searchInput');
            const searchClearBtn = document.getElementById('searchClearBtn');
            const searchSpinner = document.getElementById('searchSpinner');

            if (searchInput) {
                let searchTimeout;
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value;

                    if (searchClearBtn) {
                        searchClearBtn.style.display = searchTerm ? 'flex' : 'none';
                    }

                    if (searchSpinner) {
                        searchSpinner.style.display = 'block';
                    }

                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        navigateWithParams({
                            search: searchTerm || null
                        });
                    }, 500);
                });

                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        if (searchClearBtn) searchClearBtn.style.display = 'none';
                        navigateWithParams({
                            search: null
                        });
                        this.blur();
                    }
                });
            }

            if (searchClearBtn) {
                searchClearBtn.addEventListener('click', function() {
                    if (searchInput) {
                        searchInput.value = '';
                        searchClearBtn.style.display = 'none';
                        searchInput.focus();
                        navigateWithParams({
                            search: null
                        });
                    }
                });
            }

            document.querySelectorAll('.type-filter').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateTypeFilters();
                });
            });

            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.addEventListener('change', function() {
                    navigateWithParams({
                        sort: this.value
                    });
                });
            }

            document.querySelectorAll('.category-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    navigateToUrl(this.href);
                });
            });

            updateActiveFilters();

            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    hideLoading();
                    const skeletonGrid = document.getElementById('skeletonGrid');
                    const resultsGrid = document.querySelector('.results-grid');
                    if (skeletonGrid) skeletonGrid.style.display = 'none';
                    if (resultsGrid) resultsGrid.style.display = '';
                }
            });

            window.addEventListener('error', function(e) {
                hideLoading();
                const skeletonGrid = document.getElementById('skeletonGrid');
                const resultsGrid = document.querySelector('.results-grid');
                if (skeletonGrid) skeletonGrid.style.display = 'none';
                if (resultsGrid) resultsGrid.style.display = '';
            });
        });
    </script>
@endpush
