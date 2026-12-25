<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\PepsolLesson;
use App\Models\Member\PepsolUserLessonProgress;
use App\Models\User;

/**
 * Each method returns the kind of message to show ("success", "info" or "error") and its text.
 */
class PepsolLessonProgressService
{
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
