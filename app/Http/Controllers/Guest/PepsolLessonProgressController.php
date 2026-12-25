<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Services\Guest\PepsolLessonProgressService;
use Illuminate\Http\Request;

class PepsolLessonProgressController extends Controller
{
    public function __construct(private PepsolLessonProgressService $pepsolLessonProgressService) {}

    public function complete(Request $request, $pepsolName, $lesson)
    {
        [$type, $message] = $this->pepsolLessonProgressService->complete($request->user(), $lesson);

        return back()->with($type, $message);
    }

    public function uncomplete(Request $request, $pepsolName, $lesson)
    {
        [$type, $message] = $this->pepsolLessonProgressService->uncomplete($request->user(), $lesson);

        return back()->with($type, $message);
    }
}
