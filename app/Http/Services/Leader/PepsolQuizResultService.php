<?php

namespace App\Http\Services\Leader;

use App\Models\Member\PepsolUserQuizAttempt;
use Illuminate\Http\Request;

class PepsolQuizResultService
{
    public function getPaginatedResults(Request $request)
    {
        return PepsolUserQuizAttempt::with(['user', 'quiz'])
            ->when($request->filled('status'), function ($query) use ($request) {
                // The database spells this status "abondoned".
                $status = $request->input('status') === 'abandoned'
                    ? ['abandoned', 'abondoned']
                    : [$request->input('status')];

                $query->whereIn('status', $status);
            })
            ->when($request->filled('passed'), function ($query) use ($request) {
                $query->where('status', 'completed')->where('passed', $request->boolean('passed'));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%' . $request->input('search') . '%';

                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', fn($q) => $q->where('name', 'like', $search))
                        ->orWhereHas('quiz', fn($q) => $q->where('title', 'like', $search));
                });
            })
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * One attempt with every answer the member gave.
     */
    public function withAnswers(PepsolUserQuizAttempt $attempt): PepsolUserQuizAttempt
    {
        return $attempt->load([
            'user',
            'quiz.lesson',
            'answers.question.correctOption',
            'answers.selectedOption',
        ]);
    }
}
