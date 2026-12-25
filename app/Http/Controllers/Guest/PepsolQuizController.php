<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\PepsolLesson;
use App\Models\PepsolName;
use App\Models\PepsolQuiz;
use App\Models\PepsolUserAnswer;
use App\Models\PepsolUserQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PepsolQuizController extends Controller
{
    public function showQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id && $lesson->isPublished(), 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_if($quiz->status !== 'published', 404);

        $quiz->loadCount('questions');

        $userAttempts = null;
        if (Auth::check()) {
            $userAttempts = PepsolUserQuizAttempt::where('user_id', Auth::id())
                ->where('pepsol_quiz_id', $quiz->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $pepsolName->load([
            'lessons' => function ($query) {
                $query->published()->with(['topic', 'quizzes' => function ($q) {
                    $q->where('status', 'published');
                }])
                    ->orderBy('pepsol_topic_id')
                    ->orderBy('id');
            },
        ]);

        $lessonsByTopic = $pepsolName->lessons->groupBy(function ($l) {
            return $l->topic->name ?? 'Uncategorized';
        });

        $allLessons = $pepsolName->lessons->values();

        return view('guest.pepsol.quiz-intro', compact(
            'pepsolName',
            'lesson',
            'quiz',
            'userAttempts',
            'lessonsByTopic',
            'allLessons'
        ));
    }

    public function startQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id && $lesson->isPublished(), 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_if($quiz->status !== 'published', 404);

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // An attempt that was started but not submitted is continued, so leaving the page does not use it up.
        $unfinished = $this->unfinishedAttempt($quiz);

        if ($unfinished) {
            return redirect()->route('pepsol.quiz.take', [
                'pepsolName' => $pepsolName,
                'lesson' => $lesson,
                'quiz' => $quiz,
                'attempt' => $unfinished->id
            ]);
        }

        $attemptCount = PepsolUserQuizAttempt::where('user_id', Auth::id())
            ->where('pepsol_quiz_id', $quiz->id)
            ->count();

        if (!$quiz->allow_retake && $attemptCount > 0) {
            return redirect()->route('pepsol.quiz.show', [
                'pepsolName' => $pepsolName,
                'lesson' => $lesson,
                'quiz' => $quiz
            ])->with('error', 'You have already taken this quiz.');
        }

        if ($quiz->max_attempts && $attemptCount >= $quiz->max_attempts) {
            return redirect()->route('pepsol.quiz.show', [
                'pepsolName' => $pepsolName,
                'lesson' => $lesson,
                'quiz' => $quiz
            ])->with('error', 'You have reached the maximum number of attempts.');
        }

        $attempt = PepsolUserQuizAttempt::create([
            'user_id' => Auth::id(),
            'pepsol_quiz_id' => $quiz->id,
            'attempt_number' => $attemptCount + 1,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('pepsol.quiz.take', [
            'pepsolName' => $pepsolName,
            'lesson' => $lesson,
            'quiz' => $quiz,
            'attempt' => $attempt->id
        ]);
    }

    public function takeQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id, 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_unless($attempt->pepsol_quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === Auth::id(), 403);
        abort_if($attempt->status !== 'in_progress', 404);

        $quiz->load(['questions' => function ($query) {
            $query->orderBy('sort_order')->with(['options' => function ($q) {
                $q->orderBy('sort_order');
            }]);
        }]);

        return view('guest.pepsol.quiz-take', compact(
            'pepsolName',
            'lesson',
            'quiz',
            'attempt'
        ));
    }

    public function submitQuiz(Request $request, PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id, 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_unless($attempt->pepsol_quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === Auth::id(), 403);
        abort_if($attempt->status !== 'in_progress', 404);

        $request->validate([
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|integer',
        ]);

        $answers = $request->input('answers') ?? [];

        DB::transaction(function () use ($quiz, $attempt, $answers) {
            // Two submits at the same time must not both be saved.
            $attempt = PepsolUserQuizAttempt::lockForUpdate()->findOrFail($attempt->id);
            abort_if($attempt->status !== 'in_progress', 404);

            $totalPoints = 0;
            $earnedPoints = 0;

            // Every question of the quiz counts. One without an answer is wrong.
            foreach ($quiz->questions()->with('options')->orderBy('sort_order')->orderBy('id')->get() as $question) {
                $optionId = $answers[$question->id] ?? null;
                $option = $optionId ? $question->options->firstWhere('id', (int) $optionId) : null;

                if ($optionId && !$option) {
                    throw ValidationException::withMessages([
                        'answers' => 'This quiz was changed while you were taking it. Please check your answers and submit again.',
                    ]);
                }

                $isCorrect = (bool) $option?->is_correct;

                $attempt->answers()->create([
                    'pepsol_question_id' => $question->id,
                    'selected_option_id' => $option?->id,
                    'is_correct' => $isCorrect,
                ]);

                $totalPoints += $question->points;
                $earnedPoints += $isCorrect ? $question->points : 0;
            }

            $percentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;

            $attempt->update([
                'score' => $earnedPoints,
                'total_points' => $totalPoints,
                'percentage' => $percentage,
                'passed' => $percentage >= $quiz->passing_score,
                'completed_at' => now(),
                'status' => 'completed',
            ]);
        });

        return redirect()->route('pepsol.quiz.result', [
            'pepsolName' => $pepsolName,
            'lesson' => $lesson,
            'quiz' => $quiz,
            'attempt' => $attempt->id
        ]);
    }

    public function quizResult(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id, 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_unless($attempt->pepsol_quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === Auth::id(), 403);
        abort_if($attempt->status !== 'completed', 404);

        $attempt->load(['answers.question', 'answers.selectedOption']);
        $hasUnfinished = $this->unfinishedAttempt($quiz) !== null;

        return view('guest.pepsol.quiz-result', compact(
            'pepsolName',
            'lesson',
            'quiz',
            'attempt',
            'hasUnfinished'
        ));
    }

    /**
     * The signed-in member's oldest attempt that was started but not submitted.
     */
    private function unfinishedAttempt(PepsolQuiz $quiz): ?PepsolUserQuizAttempt
    {
        return $quiz->userAttempts()->where('status', 'in_progress')->oldest('id')->first();
    }
}
