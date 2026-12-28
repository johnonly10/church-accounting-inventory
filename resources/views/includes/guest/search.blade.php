{{-- The search box opened by every link with data-search-open, see resources/js/components/search.js --}}
<dialog class="sr sr-dialog" id="searchDialog" aria-label="Search the site" data-url="{{ route('search.suggest') }}">
    <form action="{{ route('search') }}" method="GET" role="search" class="sr-form" data-search-form>
        <i class="fas fa-search" aria-hidden="true"></i>
        <input type="search" name="q" class="sr-input" maxlength="100" autocomplete="off" enterkeyhint="search"
            placeholder="Search lessons, events..." aria-label="Search the site">
        <button type="button" class="sr-close" data-search-close aria-label="Close search">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </form>
    <div class="sr-results" data-search-results></div>
</dialog>
