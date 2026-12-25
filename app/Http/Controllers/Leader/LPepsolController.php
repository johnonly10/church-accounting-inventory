<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Pepsol\Lesson\SaveLessonRequest;
use App\Http\Services\Leader\PepsolService;
use App\Models\Leader\Pepsol;
use Illuminate\Http\Request;

class LPepsolController extends Controller
{
    public function __construct(private PepsolService $pepsolService) {}

    public function index(Request $request)
    {
        $pepsols = $this->pepsolService->getPaginatedModules($request);
        $categories = $this->pepsolService->categoriesWithCount();

        return view('leader.pepsol.index', compact('pepsols', 'categories'));
    }

    public function create()
    {
        return view('leader.pepsol.create', $this->pepsolService->formOptions());
    }

    public function store(SaveLessonRequest $request)
    {
        try {
            $this->pepsolService->create($request);
        } catch (\Throwable $e) {
            return $this->failed($e, 'The module could not be saved. Your entries are still here, so please try again.');
        }

        return redirect()->route('leader.pepsol.index')->with('success', 'Discipleship module created successfully!');
    }

    public function edit(Request $request, $id)
    {
        $pepsol = $this->pepsolService->findForEdit($id);
        $firstLesson = $this->pepsolService->lessonToEdit($pepsol, $request);

        return view('leader.pepsol.edit', compact('pepsol', 'firstLesson') + $this->pepsolService->formOptions('name'));
    }

    public function update(SaveLessonRequest $request, $id)
    {
        $pepsol = Pepsol::findOrFail($id);
        $lesson = $this->pepsolService->lessonToUpdate($pepsol, $request);

        try {
            $this->pepsolService->update($pepsol, $lesson, $request);
        } catch (\Throwable $e) {
            return $this->failed($e, 'The module could not be updated. Your entries are still here, so please try again.');
        }

        return redirect()->route('leader.pepsol.index')->with('success', 'Discipleship module updated successfully!');
    }

    public function destroy($id)
    {
        if (!$this->pepsolService->delete($id)) {
            return redirect()->route('leader.pepsol.index')
                ->with('error', 'Members have already studied this module, so deleting it would erase their progress and quiz results. Set it to Draft to hide it instead.');
        }

        return redirect()->route('leader.pepsol.index')->with('success', 'Discipleship module deleted successfully!');
    }

    private function failed(\Throwable $e, string $message)
    {
        report($e);

        return back()->withErrors(['error' => $message])->withInput();
    }
}
