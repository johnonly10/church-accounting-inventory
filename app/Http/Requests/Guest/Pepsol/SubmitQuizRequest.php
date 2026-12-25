<?php

namespace App\Http\Requests\Guest\Pepsol;

use App\Http\Services\Guest\PepsolQuizService;
use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizRequest extends FormRequest
{
    /**
     * Only the member who started the attempt can submit it, and only once.
     */
    public function authorize(PepsolQuizService $quizzes): bool
    {
        $quizzes->ensureAttempt(
            $this->route('pepsolName'),
            $this->route('lesson'),
            $this->route('quiz'),
            $this->route('attempt'),
            'in_progress'
        );

        return true;
    }

    public function rules(): array
    {
        return [
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|integer',
        ];
    }
}
