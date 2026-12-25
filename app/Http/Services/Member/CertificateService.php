<?php

namespace App\Http\Services\Member;

use App\Models\Leader\Pepsol;
use App\Models\Member\PepsolCertificate;
use App\Models\Member\PepsolUserLessonProgress;
use App\Models\Member\PepsolUserQuizAttempt;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * A member earns the certificate of a pepsol by completing all of its lessons and passing all of its quizzes.
 * It is saved at that moment and stays, also when the pepsol gets new lessons, is changed or is deleted.
 */
class CertificateService
{
    /**
     * The member's certificates, and how far they are with every other published pepsol.
     *
     * @return array{certificates: Collection, inProgress: Collection}
     */
    public function overview(User $user): array
    {
        $has = PepsolCertificate::where('user_id', $user->id)->whereNotNull('pepsol_id')->pluck('pepsol_id');
        $progress = $this->progress($user, Pepsol::where('status', 'published')
            ->has('lessons')
            ->whereNotIn('id', $has)
            ->orderBy('id')
            ->get());

        // Also saves one that was earned without a new lesson or quiz, such as when a leader removes a quiz.
        [$earned, $inProgress] = $progress->partition(fn($item) => $item->earnedAt !== null);
        $earned->each(fn($item) => $this->save($user, $item));

        return [
            'certificates' => PepsolCertificate::where('user_id', $user->id)->orderBy('earned_at')->orderBy('id')->get(),
            'inProgress' => $inProgress->values(),
        ];
    }

    /**
     * Save the certificate if this member has just earned it. Returns it only when it is new.
     */
    public function award(User $user, ?Pepsol $pepsol): ?PepsolCertificate
    {
        if ($user->roletype !== 'MEMBER' || $pepsol?->status !== 'published' || $this->of($user, $pepsol)) {
            return null;
        }

        $progress = $this->progress($user, Pepsol::whereKey($pepsol->id)->get())->first();

        return $progress?->earnedAt ? $this->save($user, $progress) : null;
    }

    public function of(User $user, ?Pepsol $pepsol): ?PepsolCertificate
    {
        return $pepsol
            ? PepsolCertificate::where('user_id', $user->id)->where('pepsol_id', $pepsol->id)->first()
            : null;
    }

    public function pdf(PepsolCertificate $certificate, bool $download)
    {
        $pdf = Pdf::loadView('member.certificate.pdf', compact('certificate'))
            ->setPaper('a4', 'landscape')
            ->setOption('isFontSubsettingEnabled', true); // Only the letters that are used, for a small file
        $file = 'certificate-' . (Str::slug($certificate->name) ?: $certificate->id) . '.pdf';

        return $download ? $pdf->download($file) : $pdf->stream($file);
    }

    private function save(User $user, object $progress): PepsolCertificate
    {
        return PepsolCertificate::firstOrCreate(
            ['user_id' => $user->id, 'pepsol_id' => $progress->pepsol->id],
            [
                'name' => Str::limit($progress->name, 250),
                'description' => $progress->pepsol->description,
                'earned_at' => $progress->earnedAt,
            ]
        );
    }

    private function progress(User $user, Collection $pepsols): Collection
    {
        $pepsols->load(['lessons.name', 'lessons.quizzes' => fn($query) => $query->where('status', 'published')]);

        $lessonDates = PepsolUserLessonProgress::where('user_id', $user->id)
            ->where('completed', true)
            ->get()
            ->mapWithKeys(fn($progress) => [$progress->pepsol_lesson_id => $progress->completed_at ?? $progress->updated_at]);

        // The first time each quiz was passed
        $quizDates = PepsolUserQuizAttempt::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('passed', true)
            ->latest('id')
            ->get()
            ->mapWithKeys(fn($attempt) => [$attempt->pepsol_quiz_id => $attempt->completed_at ?? $attempt->updated_at]);

        return $pepsols->map(function ($pepsol) use ($lessonDates, $quizDates) {
            $lessons = $pepsol->lessons->modelKeys();
            $quizzes = $pepsol->lessons->flatMap->quizzes->pluck('id')->all();
            $done = $lessonDates->only($lessons);
            $passed = $quizDates->only($quizzes);

            // Without a quiz there is no test to pass, so there is no certificate yet.
            $earned = $quizzes && $done->count() === count($lessons) && $passed->count() === count($quizzes);

            return (object) [
                'pepsol' => $pepsol,
                'name' => $pepsol->lessons->pluck('name.name')->filter()->unique()->join(', ', ' and ') ?: 'Pepsol',
                'lessonTotal' => count($lessons),
                'lessonsDone' => $done->count(),
                'quizTotal' => count($quizzes),
                'quizzesPassed' => $passed->count(),
                'earnedAt' => $earned ? ($done->values()->concat($passed->values())->filter()->max() ?? now()) : null,
            ];
        });
    }
}
