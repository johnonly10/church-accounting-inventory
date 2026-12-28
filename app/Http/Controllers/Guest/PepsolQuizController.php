<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\Pepsol\SubmitQuizRequest;
use App\Http\Services\Guest\PepsolQuizService;
use App\Http\Services\Member\CertificateService;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use App\Models\Leader\PepsolQuiz;
use App\Models\Member\PepsolUserQuizAttempt;
use Illuminate\Support\Facades\Auth;

class PepsolQuizController extends Controller
{
    public function __construct(
        private PepsolQuizService $pepsolQuizService,
        private CertificateService $certificateService,
    ) {}

    public function showQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz)
    {
        $this->pepsolQuizService->ensureVisible($pepsolName, $lesson, $quiz);

        return view('guest.pepsol.quiz-intro', $this->pepsolQuizService->intro($pepsolName, $lesson, $quiz));
    }

    public function startQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz)
    {
        $this->pepsolQuizService->ensureVisible($pepsolName, $lesson, $quiz);

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // An attempt that was started but not submitted is continued, so leaving the page does not use it up.
        $attempt = $this->pepsolQuizService->unfinishedAttempt($quiz);

        if (!$attempt && $reason = $this->pepsolQuizService->reasonNotToStart($quiz)) {
            return redirect()->route('pepsol.quiz.show', compact('pepsolName', 'lesson', 'quiz'))->with('error', $reason);
        }

        $attempt ??= $this->pepsolQuizService->start($quiz);

        return redirect()->route('pepsol.quiz.take', compact('pepsolName', 'lesson', 'quiz', 'attempt'));
    }

    public function takeQuiz(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        $this->pepsolQuizService->ensureAttempt($pepsolName, $lesson, $quiz, $attempt, 'in_progress');
        $this->pepsolQuizService->loadQuestions($quiz);

        return view('guest.pepsol.quiz-take', compact('pepsolName', 'lesson', 'quiz', 'attempt'));
    }

    public function submitQuiz(SubmitQuizRequest $request, PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        $this->pepsolQuizService->submit($quiz, $attempt, $request->input('answers') ?? []);
        $this->certificateService->award($request->user(), $lesson->pepsol);

        return redirect()->route('pepsol.quiz.result', compact('pepsolName', 'lesson', 'quiz', 'attempt'));
    }

    public function quizResult(PepsolName $pepsolName, PepsolLesson $lesson, PepsolQuiz $quiz, PepsolUserQuizAttempt $attempt)
    {
        $this->pepsolQuizService->ensureAttempt($pepsolName, $lesson, $quiz, $attempt, 'completed');

        $attempt->load(['answers.question', 'answers.selectedOption']);
        $hasUnfinished = $this->pepsolQuizService->unfinishedAttempt($quiz) !== null;

        // Certificates are for members, in their profile.
        $certificate = Auth::user()->roletype === 'MEMBER'
            ? $this->certificateService->of(Auth::user(), $lesson->pepsol)
            : null;

        return view('guest.pepsol.quiz-result', compact('pepsolName', 'lesson', 'quiz', 'attempt', 'hasUnfinished', 'certificate'));
    }
}
