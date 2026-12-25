<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Pepsol\Quiz\SaveQuizRequest;
use App\Http\Services\Leader\PepsolQuizService;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolQuiz;
use Illuminate\Http\Request;

class LPepsolQuizController extends Controller
{
    public function __construct(private PepsolQuizService $pepsolQuizService) {}

    public function index(Request $request)
    {
        $quizzes = $this->pepsolQuizService->getPaginatedQuizzes($request);
        $lessons = PepsolLesson::orderBy('title')->get(['id', 'title']);

        return view('leader.pepsol.quiz.index', compact('quizzes', 'lessons'));
    }

    public function create()
    {
        $lessons = PepsolLesson::with('pepsol')->get();

        return view('leader.pepsol.quiz.create', compact('lessons'));
    }

    public function store(SaveQuizRequest $request)
    {
        $this->pepsolQuizService->create($request->quizData(), $request->validated('questions'));

        return redirect()->route('leader.pepsol-quiz.index')->with('success', 'Quiz created successfully.');
    }

    public function edit(PepsolQuiz $pepsol_quiz)
    {
        $lessons = PepsolLesson::with('pepsol')->get();

        return view('leader.pepsol.quiz.edit', compact('lessons') + $this->pepsolQuizService->editData($pepsol_quiz));
    }

    public function update(SaveQuizRequest $request, PepsolQuiz $pepsol_quiz)
    {
        $this->pepsolQuizService->update($pepsol_quiz, $request->quizData(), $request->validated('questions'));

        return redirect()->route('leader.pepsol-quiz.index')->with('success', 'Quiz updated successfully.');
    }

    public function destroy(PepsolQuiz $pepsol_quiz)
    {
        if (!$this->pepsolQuizService->delete($pepsol_quiz)) {
            return redirect()->route('leader.pepsol-quiz.index')
                ->with('error', 'Members have already taken this quiz, so deleting it would erase their results. Set it to Draft to hide it instead.');
        }

        return redirect()->route('leader.pepsol-quiz.index')->with('success', 'Quiz deleted successfully.');
    }
}
