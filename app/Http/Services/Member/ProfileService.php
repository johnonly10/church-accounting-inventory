<?php

namespace App\Http\Services\Member;

use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolType;
use App\Models\Member\PepsolUserQuizAttempt;
use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileService
{
    private const TABS = ['overview', 'lessons', 'quizzes', 'certificates', 'events', 'ministry', 'password'];

    private const PHOTOS = 'Member/Profile';

    public function __construct(
        private CertificateService $certificates,
        private MinistryApplicationService $applications,
        private MinistryScheduleService $schedule,
    ) {}

    /**
     * Everything on the profile page: the member's details, lessons, quizzes and events.
     */
    public function overview(User $user, ?string $tab, int $year = 0): array
    {
        $user->load(['department', 'leader', 'ministry', 'pepsolType']);

        $completedLessons = $user->completedLessons()
            ->with(['name', 'topic', 'pepsol'])
            ->wherePivot('completed', true)
            ->orderByPivot('completed_at', 'desc')
            ->get();

        $published = PepsolLesson::published()
            ->with(['name', 'topic'])
            ->orderBy('pepsol_name_id')
            ->orderBy('pepsol_topic_id')
            ->orderBy('id')
            ->get();

        $quizzes = $this->quizzes($user);

        return $this->certificates->overview($user) + $this->events($user, $year) 
            + $this->applications->overview($user) + $this->schedule->overview($user) + [
            'user' => $user,
            'tab' => in_array($tab, self::TABS, true) ? $tab : 'overview',
            'completedLessons' => $completedLessons,
            'lessonTotal' => $published->count(),
            'lessonsDone' => $published->whereIn('id', $completedLessons->modelKeys())->count(),
            'nextLesson' => $published->whereNotIn('id', $completedLessons->modelKeys())->first(),
            'quizzes' => $quizzes,
            'quizzesPassed' => $quizzes->where('passed', true)->count(),
            'unfinished' => $quizzes->first(fn($quiz) => $quiz->unfinished && $quiz->open),
        ];
    }

    /**
     * The lists on the edit form.
     */
    public function choices(User $user): array
    {
        $ministries = $this->options(Ministry::class, $user->ministry_id);

        // Members join these ministries with an application. Their own ministry stays in the list.
        $ministries->forget(Ministry::withApplications()->pluck('id')->diff([$user->ministry_id])->all());

        return [
            'department_id' => ['Department', $this->options(Department::class, $user->department_id)],
            'leader_id' => ['Leader', $this->options(Leader::class, $user->leader_id)],
            'ministry_id' => ['Ministry', $ministries],
            'pepsol_type_id' => ['PEPSOL type', $this->options(PepsolType::class, $user->pepsol_type_id)],
        ];
    }

    public function update(User $user, array $data, ?UploadedFile $photo, bool $removePhoto): void
    {
        unset($data['profile_image'], $data['remove_image']);

        $oldPhoto = null;

        if ($photo) {
            $oldPhoto = $user->path;
            $data['path'] = $this->savePhoto($user, $photo);
        } elseif ($removePhoto) {
            $oldPhoto = $user->path;
            $data['path'] = null;
        }

        $user->update($data);

        $this->deletePhoto($oldPhoto);
    }

    /**
     * The events the member joined, the latest first. The year is the year the event takes place;
     * a year without events shows all of them.
     */
    private function events(User $user, int $year): array
    {
        $events = $user->joinedEvents()->orderByDesc('start_at')->get();
        $years = $events->countBy(fn($event) => $event->start_at->year);
        $year = $years->has($year) ? $year : null;

        return [
            'joinedEvents' => $year ? $events->filter(fn($event) => $event->start_at->year === $year) : $events,
            'eventYears' => $years,
            'eventYear' => $year,
        ];
    }

    /**
     * One row for each quiz the member has started, the latest first.
     */
    private function quizzes(User $user)
    {
        return PepsolUserQuizAttempt::with(['quiz.lesson.name', 'quiz.lesson.pepsol'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->get()
            ->filter(fn($attempt) => $attempt->quiz?->lesson?->name)
            ->groupBy('pepsol_quiz_id')
            ->map(function ($attempts) {
                $quiz = $attempts->first()->quiz;
                $finished = $attempts->where('status', 'completed');

                return (object) [
                    'quiz' => $quiz,
                    'lesson' => $quiz->lesson,
                    'open' => $quiz->status === 'published' && $quiz->lesson->isPublished(),
                    'attempts' => $attempts->count(),
                    'best' => $finished->max('percentage'),
                    'passed' => $finished->contains('passed', true),
                    'latest' => $finished->first(),
                    'unfinished' => $attempts->where('status', 'in_progress')->last(),
                ];
            })
            ->values();
    }

    /**
     * Everything that can be chosen, plus the member's own choice when it has been archived since,
     * so saving the form does not clear it.
     */
    private function options(string $model, ?int $current)
    {
        return $model::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->orWhere('id', $current))
            ->orderBy('name')
            ->pluck('name', 'id');
    }

    private function savePhoto(User $user, UploadedFile $photo): string
    {
        $name = time() . '_' . $user->id . '_' . Str::random(8) . '.' . $photo->extension();

        // Saved where the site reads it. On this site public/storage is a folder of its own, not a link.
        $photo->move(public_path('storage/' . self::PHOTOS), $name);

        return self::PHOTOS . '/' . $name;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && Str::startsWith($path, self::PHOTOS . '/') && basename($path) !== 'default.jpg' && !Str::contains($path, '..')) {
            File::delete(public_path('storage/' . $path));
        }
    }
}
