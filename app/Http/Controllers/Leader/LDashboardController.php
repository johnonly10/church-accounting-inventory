<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Pepsol;
use App\Models\PepsolLesson;
use App\Models\PepsolName;
use App\Models\PepsolQuiz;
use App\Models\PepsolUserLessonProgress;
use App\Models\PepsolUserQuizAttempt;
use Carbon\CarbonImmutable;

class LDashboardController extends Controller
{
    private const TIMEZONE = 'Asia/Manila';

    /**
     * What members are doing, what is coming up and what still needs work.
     */
    public function index()
    {
        // Event times are saved as they were typed, which is Philippine time.
        $upcoming = Event::where('ends_at', '>=', CarbonImmutable::now(self::TIMEZONE)->toDateTimeString());

        $finishedQuizzes = PepsolUserQuizAttempt::where('status', 'completed');
        $taken = (clone $finishedQuizzes)->count();
        $passed = (clone $finishedQuizzes)->where('passed', true)->count();

        return view('leader.dashboard.index', [
            'lessonCount' => PepsolLesson::count(),
            'quizCount' => PepsolQuiz::where('status', 'published')->count(),
            'memberCount' => PepsolUserLessonProgress::where('completed', true)->select('user_id')
                ->union(PepsolUserQuizAttempt::select('user_id'))
                ->get()
                ->count(),
            'passRate' => $taken ? round($passed / $taken * 100) : null,
            'taken' => $taken,
            'upcomingCount' => (clone $upcoming)->count(),
            'upcomingEvents' => $upcoming->orderBy('start_at')->limit(5)->get(),
            'recentAttempts' => PepsolUserQuizAttempt::with(['user', 'quiz'])
                ->where('status', 'completed')
                ->latest('completed_at')
                ->limit(5)
                ->get(),
            'todo' => $this->todo(),
            'trend' => $this->trend(),
            'finishedByName' => $this->finishedByName(),
        ]);
    }

    /**
     * Work that is waiting, with the page where it can be done.
     */
    private function todo(): array
    {
        $items = [
            [
                'count' => Contact::ready() ? Contact::doesntHave('replies')->count() : 0,
                'one' => 'message has no reply',
                'many' => 'messages have no reply',
                'url' => route('leader.contacts.index', ['status' => 'pending']),
            ],
            [
                'count' => Pepsol::where('status', 'draft')->count(),
                'one' => 'module is still a draft',
                'many' => 'modules are still drafts',
                'url' => route('leader.pepsol.index', ['status' => 'draft']),
            ],
            [
                'count' => PepsolQuiz::where('status', 'draft')->count(),
                'one' => 'quiz is still a draft',
                'many' => 'quizzes are still drafts',
                'url' => route('leader.pepsol-quiz.index', ['status' => 'draft']),
            ],
            [
                'count' => PepsolLesson::doesntHave('quizzes')->count(),
                'one' => 'lesson has no quiz',
                'many' => 'lessons have no quiz',
                'url' => route('leader.pepsol-quiz.create'),
            ],
        ];

        return array_filter($items, fn($item) => $item['count'] > 0);
    }

    /**
     * Lessons finished and quizzes taken in each of the last six months.
     */
    private function trend(): array
    {
        $start = CarbonImmutable::now(self::TIMEZONE)->startOfMonth()->subMonths(5);

        $byMonth = fn($query) => $query
            ->where('completed_at', '>=', $start->utc())
            ->pluck('completed_at')
            ->countBy(fn($date) => $date->timezone(self::TIMEZONE)->format('Y-m'));

        $lessons = $byMonth(PepsolUserLessonProgress::where('completed', true));
        $quizzes = $byMonth(PepsolUserQuizAttempt::where('status', 'completed'));

        $trend = ['labels' => [], 'lessons' => [], 'quizzes' => []];

        for ($i = 0; $i < 6; $i++) {
            $month = $start->addMonths($i);
            $trend['labels'][] = $month->format('M Y');
            $trend['lessons'][] = $lessons[$month->format('Y-m')] ?? 0;
            $trend['quizzes'][] = $quizzes[$month->format('Y-m')] ?? 0;
        }

        return $trend;
    }

    /**
     * The names whose lessons members finish most.
     */
    private function finishedByName()
    {
        return PepsolName::query()
            ->join('pepsol_lessons', 'pepsol_lessons.pepsol_name_id', '=', 'pepsol_names.id')
            ->join('pepsol_user_lesson_progress', 'pepsol_user_lesson_progress.pepsol_lesson_id', '=', 'pepsol_lessons.id')
            ->where('pepsol_user_lesson_progress.completed', true)
            ->groupBy('pepsol_names.id', 'pepsol_names.name')
            ->orderByDesc('total')
            ->limit(6)
            ->toBase()
            ->selectRaw('pepsol_names.name as label, COUNT(*) as total')
            ->get();
    }
}
