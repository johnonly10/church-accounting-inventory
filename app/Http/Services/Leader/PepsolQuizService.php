<?php

namespace App\Http\Services\Leader;

use App\Models\Leader\PepsolQuestion;
use App\Models\Leader\PepsolQuestionOption;
use App\Models\Leader\PepsolQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PepsolQuizService
{
    public function getPaginatedQuizzes(Request $request)
    {
        return PepsolQuiz::with('lesson.pepsol')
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
    }

    /**
     * Everything the edit form needs. Members' answers are deleted together with a question
     * or option, so the ones that were answered cannot be removed.
     */
    public function editData(PepsolQuiz $quiz): array
    {
        $quiz->load([
            'questions' => fn($query) => $query->orderBy('sort_order')->orderBy('id'),
            'questions.options',
            'lesson.pepsol',
        ]);

        $answeredQuestionIds = $quiz->questions()->has('userAnswers')->pluck('id');

        return [
            'pepsol_quiz' => $quiz,
            'answeredQuestionIds' => $answeredQuestionIds,
            'answeredOptionIds' => PepsolQuestionOption::whereIn('pepsol_question_id', $answeredQuestionIds)
                ->has('userAnswers')
                ->pluck('id'),
        ];
    }

    public function create(array $data, array $questions): void
    {
        DB::transaction(function () use ($data, $questions) {
            $this->saveQuestions(PepsolQuiz::create($data), $questions);
        });
    }

    public function update(PepsolQuiz $quiz, array $data, array $questions): void
    {
        DB::transaction(function () use ($quiz, $data, $questions) {
            $quiz->update($data);
            $this->saveQuestions($quiz, $questions);
        });
    }

    /**
     * False when members have taken the quiz, so it was kept. The database deletes their results together with it.
     */
    public function delete(PepsolQuiz $quiz): bool
    {
        if ($quiz->attempts()->exists()) {
            return false;
        }

        $quiz->delete();

        return true;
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
