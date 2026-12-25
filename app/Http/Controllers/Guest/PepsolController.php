<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\PepsolCategory;
use App\Models\PepsolLesson;
use App\Models\PepsolName;
use App\Models\PepsolType;
use App\Models\PepsolUserLessonProgress;
use Illuminate\Http\Request;


class PepsolController extends Controller
{
    public function index(Request $request)
    {
        $categories = PepsolCategory::withCount(['pepsols' => fn($query) => $query->where('status', 'published')])->get();
        $types = PepsolType::all();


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

        $names = $namesQuery->paginate(12)->withQueryString();

        return view('guest.pepsol.index', compact('names', 'categories', 'types'));
    }

    public function lesson(PepsolName $pepsolName)
    {
        $pepsolName->load([
            'lessons' => function ($query) {
                $query->published()->with('topic')
                    ->orderBy('pepsol_topic_id')
                    ->orderBy('id');
            },
        ]);

        $lessonsByTopic = $pepsolName->lessons->groupBy(function ($lesson) {
            return $lesson->topic->name ?? 'Uncategorized';
        });

        $completedLessonIds = [];
        if (auth()->check()) {
            $completedLessonIds = PepsolUserLessonProgress::where('user_id', auth()->id())
                ->where('completed', true)
                ->pluck('pepsol_lesson_id')
                ->toArray();
        }

        return view('guest.pepsol.lesson', [
            'pepsolName' => $pepsolName,
            'lessonsByTopic' => $lessonsByTopic,
            'completedLessonIds' => $completedLessonIds,
        ]);
    }

    public function details(PepsolName $pepsolName, PepsolLesson $lesson)
    {
        abort_unless($lesson->pepsol_name_id === $pepsolName->id && $lesson->isPublished(), 404);

        $lesson->load(['topic', 'parts.blocks', 'quizzes' => function ($query) {
            $query->where('status', 'published')->withCount('questions');
        }]);

        $partLabels = [
            'header'     => 'Opening',
            'body'       => 'Teaching',
            'end'        => 'Reflection',
            'conclusion' => 'Closing',
        ];

        $partOrder = array_flip(array_keys($partLabels));
        $orderedParts = $lesson->parts->sortBy(function ($part) use ($partOrder) {
            return $partOrder[$part->part_key] ?? 99;
        });

        $pepsolName->load([
            'lessons' => function ($query) {
                $query->published()->with(['topic', 'quizzes' => function ($q) {
                    $q->where('status', 'published');
                }])
                    ->orderBy('pepsol_topic_id')
                    ->orderBy('id');
            },
        ]);

        $lessonsByTopic = $pepsolName->lessons->groupBy(function ($l) {
            return $l->topic->name ?? 'Uncategorized';
        });

        $allLessons = $pepsolName->lessons->values();
        $currentIndex = $allLessons->search(function ($l) use ($lesson) {
            return $l->id === $lesson->id;
        });

        $previousLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex !== false && $currentIndex < $allLessons->count() - 1
            ? $allLessons[$currentIndex + 1]
            : null;

        return view('guest.pepsol.details', [
            'pepsolName'      => $pepsolName,
            'lesson'          => $lesson,
            'orderedParts'    => $orderedParts,
            'partLabels'      => $partLabels,
            'lessonsByTopic'  => $lessonsByTopic,
            'allLessons'      => $allLessons,
            'currentIndex'    => $currentIndex,
            'previousLesson'  => $previousLesson,
            'nextLesson'      => $nextLesson,
        ]);
    }
}
