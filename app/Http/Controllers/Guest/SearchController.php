<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\SearchRequest;
use App\Http\Services\Guest\SearchService;

class SearchController extends Controller
{
    public function __construct(private SearchService $searchService) {}

    public function index(SearchRequest $request)
    {
        return view('guest.search.index', $this->searchService->search($request->term(), 30));
    }

    /**
     * The same results as a small piece of HTML, for the search box while typing.
     */
    public function suggest(SearchRequest $request)
    {
        return view('guest.search.results', $this->searchService->search($request->term(), 6));
    }
}
