<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Services\Guest\PepsolService;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use Illuminate\Http\Request;

class PepsolController extends Controller
{
    public function __construct(private PepsolService $pepsolService) {}

    public function index(Request $request)
    {
        $names = $this->pepsolService->getPaginatedNames($request);

        return view('guest.pepsol.index', compact('names') + $this->pepsolService->filterOptions());
    }

    public function lesson(Request $request, PepsolName $pepsolName)
    {
        return view('guest.pepsol.lesson', $this->pepsolService->lessonList($pepsolName, $request->user()?->id));
    }

    public function details(PepsolName $pepsolName, PepsolLesson $lesson)
    {
        return view('guest.pepsol.details', $this->pepsolService->lessonDetails($pepsolName, $lesson));
    }
}
