// Search and filters of the Pepsol page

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
                window.location.href = window.pageData.pepsolUrl;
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
