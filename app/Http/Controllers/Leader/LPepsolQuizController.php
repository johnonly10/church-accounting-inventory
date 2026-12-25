<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pepsol\Quiz\SaveQuizRequest;
use App\Models\PepsolLesson;
use App\Models\PepsolQuestion;
use App\Models\PepsolQuestionOption;
use App\Models\PepsolQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LPepsolQuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $quizzes = PepsolQuiz::with('lesson.pepsol')
            ->withCount('questions')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhereHas('lesson', function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->lesson, function ($query, $lesson) {
                $query->where('pepsol_lesson_id', $lesson);
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $lessons = PepsolLesson::orderBy('title')->get(['id', 'title']);

        return view('leader.pepsol.quiz.index', compact('quizzes', 'lessons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lessons = PepsolLesson::with('pepsol')->get();
        return view('leader.pepsol.quiz.create', compact('lessons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveQuizRequest $request)
    {
        DB::transaction(function () use ($request) {
            $quiz = PepsolQuiz::create($request->quizData());

            $this->saveQuestions($quiz, $request->validated('questions'));
        });

        return redirect()->route('leader.pepsol-quiz.index')
            ->with('success', 'Quiz created successfully.');
    }

    public function edit(PepsolQuiz $pepsol_quiz)
    {
        $pepsol_quiz->load([
            'questions' => fn($query) => $query->orderBy('sort_order')->orderBy('id'),
            'questions.options',
            'lesson.pepsol',
        ]);
        $lessons = PepsolLesson::with('pepsol')->get();

        // Members' answers are deleted together with a question or option, so these cannot be removed.
        $answeredQuestionIds = $pepsol_quiz->questions()->has('userAnswers')->pluck('id');
        $answeredOptionIds = PepsolQuestionOption::whereIn('pepsol_question_id', $answeredQuestionIds)
            ->has('userAnswers')
            ->pluck('id');

        return view('leader.pepsol.quiz.edit', compact('pepsol_quiz', 'lessons', 'answeredQuestionIds', 'answeredOptionIds'));
    }

    public function update(SaveQuizRequest $request, PepsolQuiz $pepsol_quiz)
    {
        DB::transaction(function () use ($request, $pepsol_quiz) {
            $pepsol_quiz->update($request->quizData());

            $this->saveQuestions($pepsol_quiz, $request->validated('questions'));
        });

        return redirect()->route('leader.pepsol-quiz.index')
            ->with('success', 'Quiz updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PepsolQuiz $pepsol_quiz)
    {
        // The database deletes the members' results together with the quiz.
        if ($pepsol_quiz->attempts()->exists()) {
            return redirect()->route('leader.pepsol-quiz.index')
                ->with('error', 'Members have already taken this quiz, so deleting it would erase their results. Set it to Draft to hide it instead.');
        }

        $pepsol_quiz->delete();

        return redirect()->route('leader.pepsol-quiz.index')
            ->with('success', 'Quiz deleted successfully.');
    }

    /**
     * Get quiz status options for filters
     */
    public static function getStatusOptions()
    {
        return [
            'draft' => 'Draft',
            'published' => 'Published',
        ];
    }

    /**
     * Update the questions and options that were kept, add the new ones and delete the removed ones.
     */
    private function saveQuestions(PepsolQuiz $quiz, array $questions): void
    {
        $keptQuestions = [];

        foreach ($questions as $questionData) {
            /** @var PepsolQuestion $question */
            $question = $quiz->questions()->findOrNew($questionData['id'] ?? null);
            $question->fill([
                'question_text' => $questionData['question_text'],
                'explanation' => $questionData['explanation'] ?? null,
                'reference' => $questionData['reference'] ?? null,
                'points' => $questionData['points'],
                'sort_order' => $questionData['sort_order'],
            ]);
            $quiz->questions()->save($question);
            $keptQuestions[] = $question->id;

            $keptOptions = [];

            foreach ($questionData['options'] as $optionData) {
                $option = $question->options()->findOrNew($optionData['id'] ?? null);
                $option->fill([
                    'option_text' => $optionData['option_text'],
                    'is_correct' => $optionData['is_correct'],
                    'sort_order' => $optionData['sort_order'],
                ]);
                $question->options()->save($option);
                $keptOptions[] = $option->id;
            }

            $removedOptions = $question->options()->whereNotIn('id', $keptOptions);
            $this->refuseIfAnswered($removedOptions, "An option of the question \"{$question->question_text}\"");
            $removedOptions->delete();
        }

        $removedQuestions = $quiz->questions()->whereNotIn('id', $keptQuestions);
        $this->refuseIfAnswered($removedQuestions, 'A question');
        $removedQuestions->delete();
    }

    /**
     * Stop the save when members already answered what is being removed. The transaction undoes the rest.
     */
    private function refuseIfAnswered($removed, string $what): void
    {
        if ((clone $removed)->has('userAnswers')->exists()) {
            throw ValidationException::withMessages([
                'questions' => "{$what} was removed, but members have already answered it, so removing it would erase their answers. Nothing was saved. Open the quiz again to bring it back.",
            ]);
        }
    }
}
