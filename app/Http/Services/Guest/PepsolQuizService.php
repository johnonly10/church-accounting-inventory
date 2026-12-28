<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use App\Models\Leader\PepsolQuiz;
use App\Models\Member\PepsolUserQuizAttempt;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PepsolQuizService
{
    public function __construct(private PepsolService $pepsol) {}

    /**
     * Drafts, and quizzes opened under another lesson, are not found.
     */
    public function ensureVisible(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz): void
    {
        $this->pepsol->ensureVisible($pepsolName, $lesson);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_if($quiz->status !== 'published', 404);
    }

    /**
     * An attempt belongs to one quiz and one member. When it is at another step, such as
     * going back to a quiz that was already submitted, the member is sent to that step.
     */
    public function ensureAttempt(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt, string $status): void
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id, 404);
        abort_unless($quiz->pepsol_lesson_id === $lesson->id, 404);
        abort_unless($attempt->pepsol_quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === Auth::id(), 403);

        if ($attempt->status !== $status) {
            $route = match ($attempt->status) {
                'completed' => 'pepsol.quiz.result',
                'in_progress' => 'pepsol.quiz.take',
                default => abort(404),
            };

            throw new HttpResponseException(redirect()->route($route, compact('pepsolName', 'lesson', 'quiz', 'attempt')));
        }
    }

    /**
     * Everything on the page shown before the quiz starts.
     */
    public function intro(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz): array
    {
        $quiz->loadCount('questions');

        return $this->pepsol->sidebar($pepsolName) + [
            'pepsolName' => $pepsolName,
            'lesson' => $lesson,
            'quiz' => $quiz,
            'userAttempts' => Auth::check()
                ? $quiz->userAttempts()->orderBy('created_at', 'desc')->get()
                : null,
        ];
    }

    /**
     * Why the member cannot start another attempt, or null when they can.
     */
    public function reasonNotToStart(PepsolQuiz $quiz): ?string
    {
        $attemptCount = $quiz->userAttempts()->count();

        if (!$quiz->allow_retake && $attemptCount > 0) {
            return 'You have already taken this quiz.';
        }

        if ($quiz->max_attempts && $attemptCount >= $quiz->max_attempts) {
            return 'You have reached the maximum number of attempts.';
        }

        return null;
    }

    /**
     * The attempt to continue with, or a new one. A text says why the member cannot start.
     * An attempt that was started but not submitted is continued, so leaving the page does not use it up.
     */
    public function open(PepsolQuiz $quiz): PepsolUserQuizAttempt|string
    {
        return DB::transaction(function () use ($quiz) {
            // Two clicks at the same time wait for each other here, so they never make two attempts.
            User::lockForUpdate()->find(Auth::id());

            return $this->unfinishedAttempt($quiz) ?? $this->reasonNotToStart($quiz) ?? $this->start($quiz);
        });
    }

    private function start(PepsolQuiz $quiz): PepsolUserQuizAttempt
    {
        return PepsolUserQuizAttempt::create([
            'user_id' => Auth::id(),
            'pepsol_quiz_id' => $quiz->id,
            'attempt_number' => $quiz->userAttempts()->count() + 1,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);
    }

    public function loadQuestions(PepsolQuiz $quiz): PepsolQuiz
    {
        return $quiz->load(['questions' => function ($query) {
            $query->orderBy('sort_order')->with(['options' => function ($q) {
                $q->orderBy('sort_order');
            }]);
        }]);
    }

    /**
     * Save the answers and the score.
     */
    public function submit(PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt, array $answers): void
    {
        DB::transaction(function () use ($quiz, $attempt, $answers) {
            // Two submits at the same time must not both be saved.
            $attempt = PepsolUserQuizAttempt::lockForUpdate()->findOrFail($attempt->id);
            if ($attempt->status !== 'in_progress') {
                return;
            }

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
    }

    /**
     * The signed-in member's oldest attempt that was started but not submitted.
     */
    public function unfinishedAttempt(PepsolQuiz $quiz): ?PepsolUserQuizAttempt
    {
        return $quiz->userAttempts()->where('status', 'in_progress')->oldest('id')->first();
    }
}
