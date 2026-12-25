<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\PepsolCategory;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use App\Models\Leader\PepsolType;
use App\Models\Member\PepsolUserLessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PepsolService
{
    private const PART_LABELS = [
        'header' => 'Opening',
        'body' => 'Teaching',
        'end' => 'Reflection',
        'conclusion' => 'Closing',
    ];

    /**
     * One page of the names that have lessons, for the chosen filters and order.
     */
    public function getPaginatedNames(Request $request)
    {
        $namesQuery = PepsolName::withCount(['lessons' => fn($query) => $query->published()])
            ->whereHas('lessons', fn($query) => $query->published());

        if ($request->filled('category')) {
            $namesQuery->whereHas('lessons.pepsol', function ($q) use ($request) {
                $q->where('status', 'published');
                $q->where('pepsol_category_id', $request->category);
            });
        }

        if ($request->filled('types')) {
            $typeIds = $request->types;
            if (is_string($typeIds)) {
                $typeIds = explode(',', $typeIds);
            }
            $namesQuery->whereHas('lessons.pepsol', function ($q) use ($typeIds) {
                $q->where('status', 'published');
                $q->whereIn('pepsol_type_id', $typeIds);
            });
        }

        if ($request->filled('search')) {
            $namesQuery->where('name', 'like', '%' . $request->search . '%');
        }

        switch ($request->sort) {
            case 'title_asc':
                $namesQuery->orderBy('name', 'asc');
                break;
            case 'title_desc':
                $namesQuery->orderBy('name', 'desc');
                break;
            default:
                $namesQuery->orderBy('created_at', 'desc');
        }

        return $namesQuery->paginate(12)->withQueryString();
    }

    public function filterOptions(): array
    {
        return [
            'categories' => PepsolCategory::withCount(['pepsols' => fn($query) => $query->where('status', 'published')])->get(),
            'types' => PepsolType::all(),
        ];
    }

    /**
     * The lessons of a name grouped by topic, with the ones this person finished.
     */
    public function lessonList(PepsolName $pepsolName, ?int $userId): array
    {
        $pepsolName->load([
            'lessons' => fn($query) => $query->published()->with('topic')
                ->orderBy('pepsol_topic_id')
                ->orderBy('id'),
        ]);

        return [
            'pepsolName' => $pepsolName,
            'lessonsByTopic' => $this->groupByTopic($pepsolName->lessons),
            'completedLessonIds' => $userId
                ? PepsolUserLessonProgress::where('user_id', $userId)
                    ->where('completed', true)
                    ->pluck('pepsol_lesson_id')
                    ->toArray()
                : [],
        ];
    }

    /**
     * One lesson with its sections in reading order, and the lessons before and after it.
     */
    public function lessonDetails(PepsolName $pepsolName, PepsolLesson $lesson): array
    {
        $this->ensureVisible($pepsolName, $lesson);

        $lesson->load(['topic', 'parts.blocks', 'quizzes' => function ($query) {
            $query->where('status', 'published')->withCount('questions');
        }]);

        $partOrder = array_flip(array_keys(self::PART_LABELS));

        $sidebar = $this->sidebar($pepsolName);
        $allLessons = $sidebar['allLessons'];
        $currentIndex = $allLessons->search(fn($other) => $other->id === $lesson->id);

        return $sidebar + [
            'pepsolName' => $pepsolName,
            'lesson' => $lesson,
            'orderedParts' => $lesson->parts->sortBy(fn($part) => $partOrder[$part->part_key] ?? 99),
            'partLabels' => self::PART_LABELS,
            'currentIndex' => $currentIndex,
            'previousLesson' => $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null,
            'nextLesson' => $currentIndex !== false && $currentIndex < $allLessons->count() - 1
                ? $allLessons[$currentIndex + 1]
                : null,
        ];
    }

    /**
     * The lesson list beside a lesson or quiz.
     */
    public function sidebar(PepsolName $pepsolName): array
    {
        $pepsolName->load([
            'lessons' => fn($query) => $query->published()
                ->with(['topic', 'quizzes' => fn($q) => $q->where('status', 'published')])
                ->orderBy('pepsol_topic_id')
                ->orderBy('id'),
        ]);

        return [
            'lessonsByTopic' => $this->groupByTopic($pepsolName->lessons),
            'allLessons' => $pepsolName->lessons->values(),
        ];
    }

    /**
     * Drafts, and lessons opened under another name, are not found.
     */
    public function ensureVisible(PepsolName $pepsolName, PepsolLesson $lesson): void
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id && $lesson->isPublished(), 404);
    }

    private function groupByTopic(Collection $lessons): Collection
    {
        return $lessons->groupBy(fn($lesson) => $lesson->topic->name ?? 'Uncategorized');
    }
}
