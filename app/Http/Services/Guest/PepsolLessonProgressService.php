<?php

namespace App\Http\Services\Guest;

use App\Http\Services\Member\CertificateService;
use App\Models\Leader\PepsolLesson;
use App\Models\Member\PepsolUserLessonProgress;
use App\Models\User;

/**
 * Each method returns the kind of message to show ("success", "info" or "error") and its text.
 */
class PepsolLessonProgressService
{
    public function __construct(private CertificateService $certificates) {}

    public function complete(User $user, $lessonId): array
    {
        $lesson = PepsolLesson::published()->find($lessonId);

        if (!$lesson) {
            return ['error', 'Lesson not found.'];
        }

        $progress = PepsolUserLessonProgress::firstOrNew([
            'user_id' => $user->id,
            'pepsol_lesson_id' => $lesson->id,
        ]);

        if ($progress->completed) {
            return ['info', 'Lesson already completed.'];
        }

        $progress->completed = true;
        $progress->completed_at = now();
        $progress->save();

        if ($this->certificates->award($user, $lesson->pepsol)) {
            return ['success', 'Lesson marked as completed! You earned a certificate. Open it in your profile.'];
        }

        return ['success', 'Lesson marked as completed!'];
    }

    public function uncomplete(User $user, $lessonId): array
    {
        $lesson = PepsolLesson::find($lessonId);

        if (!$lesson) {
            return ['error', 'Lesson not found.'];
        }

        $progress = PepsolUserLessonProgress::where([
            'user_id' => $user->id,
            'pepsol_lesson_id' => $lesson->id,
        ])->first();

        if (!$progress) {
            return ['info', 'Lesson was not completed.'];
        }

        $progress->delete();

        return ['success', 'Lesson unmarked as completed.'];
    }
}
