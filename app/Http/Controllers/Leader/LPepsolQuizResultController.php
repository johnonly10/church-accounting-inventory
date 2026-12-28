<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Services\Leader\PepsolQuizResultService;
use App\Models\Member\PepsolUserQuizAttempt;
use Illuminate\Http\Request;

class LPepsolQuizResultController extends Controller
{
    public function __construct(private PepsolQuizResultService $pepsolQuizResultService) {}

    public function index(Request $request)
    {
        $attempts = $this->pepsolQuizResultService->getPaginatedResults($request);
        $statusOptions = (new PepsolUserQuizAttempt)->getStatusOptions();

        return view('leader.pepsol.result.index', compact('attempts', 'statusOptions'));
    }

    public function show(PepsolUserQuizAttempt $pepsol_result)
    {
        $attempt = $this->pepsolQuizResultService->withAnswers($pepsol_result);

        return view('leader.pepsol.result.show', compact('attempt'));
    }

    public function destroy(PepsolUserQuizAttempt $pepsol_result)
    {
        $pepsol_result->delete();

        return redirect()->route('leader.pepsol-results.index')->with('success', 'Quiz result deleted successfully.');
    }
}
