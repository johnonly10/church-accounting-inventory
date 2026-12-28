<?php

namespace Database\Seeders;

use App\Http\Services\Member\CertificateService;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolQuiz;
use App\Models\Member\PepsolCertificate;
use App\Models\Member\PepsolUserLessonProgress;
use App\Models\Member\PepsolUserQuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Two example members who completed every lesson that has a quiz:
 *
 *   member@example.com   passed every quiz, so they have the certificate
 *   member2@example.com  did not pass any quiz, so they have no certificate and can try again
 *
 * Run it alone with: php artisan db:seed --class=PepsolProgressSeeder
 * Running it again resets the lessons, quizzes and certificates of these two members only.
 */
class PepsolProgressSeeder extends Seeder
{
    public function run(CertificateService $certificates): void
    {
        DB::transaction(function () use ($certificates) {
            $this->seedMember($this->member('member@example.com', 'John Smith'), true, $certificates);
            $this->seedMember($this->member('member2@example.com', 'Maria Santos'), false, $certificates);
        });
    }

    private function member(string $email, string $name): User
    {
        return User::firstOrCreate(['email' => $email], [
            'name' => $name,
            'password' => Hash::make('password'),
            'roletype' => 'MEMBER',
        ]);
    }

    private function seedMember(User $user, bool $pass, CertificateService $certificates): void
    {
        PepsolUserLessonProgress::where('user_id', $user->id)->delete();
        PepsolUserQuizAttempt::where('user_id', $user->id)->delete();
        PepsolCertificate::where('user_id', $user->id)->delete();

        $lessons = PepsolLesson::published()
            ->whereHas('quizzes', fn($query) => $query->where('status', 'published'))
            ->with(['pepsol', 'quizzes' => fn($query) => $query->where('status', 'published')->with('questions.options')])
            ->orderBy('id')
            ->get();

        foreach ($lessons as $index => $lesson) {
            // One lesson a day, the last one yesterday
            $day = now()->subDays($lessons->count() - $index);

            PepsolUserLessonProgress::create([
                'user_id' => $user->id,
                'pepsol_lesson_id' => $lesson->id,
                'completed' => true,
                'completed_at' => $day,
            ]);

            foreach ($lesson->quizzes as $quiz) {
                $this->takeQuiz($user, $quiz, $pass, $day->copy()->addMinutes(10));
            }
        }

        $lessons->pluck('pepsol')->unique('id')->each(fn($pepsol) => $certificates->award($user, $pepsol));
    }

    /**
     * One submitted attempt with an answer for every question: all right, or too few to pass.
     */
    private function takeQuiz(User $user, PepsolQuiz $quiz, bool $pass, Carbon $startedAt): void
    {
        $total = $quiz->questions->sum('points');
        $score = 0;
        $answers = [];

        foreach ($quiz->questions as $question) {
            // A member who does not pass stays 20% below the passing score.
            $right = $pass || ($score + $question->points) / max(1, $total) * 100 <= $quiz->passing_score - 20;
            $option = $question->options->firstWhere('is_correct', $right);
            $score += $right ? $question->points : 0;

            $answers[] = [
                'pepsol_question_id' => $question->id,
                'selected_option_id' => $option?->id,
                'is_correct' => $right,
            ];
        }

        $percentage = $total > 0 ? $score / $total * 100 : 0;

        PepsolUserQuizAttempt::create([
            'user_id' => $user->id,
            'pepsol_quiz_id' => $quiz->id,
            'attempt_number' => 1,
            'score' => $score,
            'total_points' => $total,
            'percentage' => $percentage,
            'passed' => $percentage >= $quiz->passing_score,
            'started_at' => $startedAt,
            'completed_at' => $startedAt->copy()->addMinutes(15),
            'status' => 'completed',
        ])->answers()->createMany($answers);
    }
}
