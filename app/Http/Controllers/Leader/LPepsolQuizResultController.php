<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Models\PepsolUserQuizAttempt;
use Illuminate\Http\Request;

class LPepsolQuizResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $attempts = PepsolUserQuizAttempt::with(['user', 'quiz'])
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

        // Pass status options to view
        $statusOptions = [
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'abandoned' => 'Abandoned',
        ];

        return view('leader.pepsol.result.index', compact('attempts', 'statusOptions'));
    }

    /**
     * One attempt with every answer the member gave.
     */
    public function show(PepsolUserQuizAttempt $pepsol_result)
    {
        $attempt = $pepsol_result->load([
            'user',
            'quiz.lesson',
            'answers.question.correctOption',
            'answers.selectedOption',
        ]);

        return view('leader.pepsol.result.show', compact('attempt'));
    }

    public function destroy(PepsolUserQuizAttempt $pepsol_result)
    {
        $pepsol_result->delete();

        return redirect()->route('leader.pepsol-results.index')
            ->with('success', 'Quiz result deleted successfully.');
    }
}
