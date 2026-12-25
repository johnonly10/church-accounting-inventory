<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Leader;
use App\Models\Ministry;
use App\Models\PepsolLesson;
use App\Models\PepsolType;
use App\Models\PepsolUserQuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class MProfileController extends Controller
{
    private const TABS = ['overview', 'lessons', 'quizzes', 'password'];

    private const PHOTOS = 'Member/Profile';

    public function index(Request $request)
    {
        $user = Auth::user()->load(['department', 'leader', 'ministry', 'pepsolType']);
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'overview';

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

        return view('member.profile.index', [
            'user' => $user,
            'tab' => $tab,
            'completedLessons' => $completedLessons,
            'lessonTotal' => $published->count(),
            'lessonsDone' => $published->whereIn('id', $completedLessons->modelKeys())->count(),
            'nextLesson' => $published->whereNotIn('id', $completedLessons->modelKeys())->first(),
            'quizzes' => $quizzes,
            'quizzesPassed' => $quizzes->where('passed', true)->count(),
            'unfinished' => $quizzes->first(fn($quiz) => $quiz->unfinished && $quiz->open),
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        return view('member.profile.edit', [
            'user' => $user->load('pepsolType'),
            'choices' => [
                'department_id' => ['Department', $this->options(Department::class, $user->department_id)],
                'leader_id' => ['Leader', $this->options(Leader::class, $user->leader_id)],
                'ministry_id' => ['Ministry', $this->options(Ministry::class, $user->ministry_id)],
                'pepsol_type_id' => ['PEPSOL type', $this->options(PepsolType::class, $user->pepsol_type_id)],
            ],
        ]);
    }

    /**
     * Save the signed-in member's own profile. The id in the address is not used.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'leader_id' => 'nullable|exists:leaders,id',
            'ministry_id' => 'nullable|exists:ministries,id',
            'pepsol_type_id' => 'nullable|exists:pepsol_types,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ], [
            'profile_image.uploaded' => 'The photo could not be uploaded. Choose one smaller than 2 MB.',
            'profile_image.max' => 'The photo must be smaller than 2 MB.',
        ], [
            'department_id' => 'department',
            'leader_id' => 'leader',
            'ministry_id' => 'ministry',
            'pepsol_type_id' => 'PEPSOL type',
            'profile_image' => 'photo',
        ]);

        unset($validated['profile_image'], $validated['remove_image']);

        $oldPhoto = null;

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $name = time() . '_' . $user->id . '_' . Str::random(8) . '.' . $file->extension();
            // Saved where the site reads it. On this site public/storage is a folder of its own, not a link.
            $file->move(public_path('storage/' . self::PHOTOS), $name);

            $oldPhoto = $user->path;
            $validated['path'] = self::PHOTOS . '/' . $name;
        } elseif ($request->boolean('remove_image')) {
            $oldPhoto = $user->path;
            $validated['path'] = null;
        }

        $user->update($validated);
        $this->deletePhoto($oldPhoto);

        return redirect()->route('member.profiles.index')->with('success', 'Your profile was updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validateWithBag('password', [
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ], [
            'current_password.current_password' => 'This is not your current password.',
            'password.different' => 'Choose a password that is different from your current one.',
            'password.confirmed' => 'The two new passwords do not match.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return redirect()->route('member.profiles.index', ['tab' => 'password'])
            ->with('success', 'Your password was changed.');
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

    private function deletePhoto(?string $path): void
    {
        if ($path && Str::startsWith($path, self::PHOTOS . '/') && basename($path) !== 'default.jpg' && !Str::contains($path, '..')) {
            File::delete(public_path('storage/' . $path));
        }
    }
}
