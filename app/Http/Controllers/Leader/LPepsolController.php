<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pepsol\Lesson\SaveLessonRequest;
use App\Models\Pepsol;
use App\Models\PepsolCategory;
use App\Models\PepsolLesson;
use App\Models\PepsolLessonBlock;
use App\Models\PepsolName;
use App\Models\PepsolTopic;
use App\Models\PepsolType;
use App\Models\PepsolUserLessonProgress;
use App\Models\PepsolUserQuizAttempt;
use App\Support\PublicImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LPepsolController extends Controller
{
    private const COVERS = 'Images/Pepsol/Lesson';

    private const BLOCKS = 'Images/Pepsol/Blocks';

    public function index(Request $request)
    {
        $query = Pepsol::with([
            'category',
            'type',
            'creator',
            'lessons' => fn($q) => $q->withCount('quizzes')->orderBy('id'),
            'lessons.name',
            'lessons.topic',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('lessons', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('subtitle', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('pepsol_category_id', $request->category);
        }

        $pepsols = $query->latest()->latest('id')->paginate(12)->withQueryString();

        $categories = PepsolCategory::withCount('pepsols')
            ->orderBy('name')
            ->get();

        return view('leader.pepsol.index', compact(
            'pepsols',
            'categories',
        ));
    }

    public function create()
    {
        $categories = PepsolCategory::orderBy('id')->get();
        $types = PepsolType::orderBy('id')->get();
        $topics = PepsolTopic::orderBy('id')->get();
        $names = PepsolName::orderBy('id')->get();
        return view('leader.pepsol.create', compact('categories', 'types', 'topics', 'names'));
    }

    public function store(SaveLessonRequest $request)
    {
        $newFiles = [];

        try {
            DB::transaction(function () use ($request, &$newFiles) {
                $pepsol = Pepsol::create([
                    'pepsol_category_id' => $request->category,
                    'pepsol_type_id' => $request->type,
                    'created_by' => auth()->id(),
                    'description' => $request->description,
                    'guidelines' => $request->guidelines,
                    'orientation' => $request->orientation,
                    'status' => $request->status,
                ]);

                $cover = $request->hasFile('lesson_cover')
                    ? $newFiles[] = PublicImage::store($request->file('lesson_cover'), self::COVERS)
                    : null;

                $lesson = $pepsol->lessons()->create($this->lessonData($request) + ['image' => $cover]);

                $this->addParts($lesson, $request->input('parts', []), $request->file('parts', []), $newFiles);
            });
        } catch (\Throwable $e) {
            return $this->failed($e, $newFiles, 'The module could not be saved. Your entries are still here, so please try again.');
        }

        return redirect()->route('leader.pepsol.index')
            ->with('success', 'Discipleship module created successfully!');
    }

    public function edit(Request $request, $id)
    {
        $pepsol = Pepsol::with([
            'category',
            'type',
            'creator',
            'lessons' => fn($query) => $query->orderBy('id'),
            'lessons.parts.blocks' => fn($query) => $query->orderBy('sort_order')->orderBy('id'),
        ])->findOrFail($id);

        // A module can hold several sessions. The first one opens unless another is chosen.
        $firstLesson = $request->filled('lesson')
            ? $pepsol->lessons->firstWhere('id', (int) $request->input('lesson')) ?? abort(404)
            : $pepsol->lessons->first();

        $categories = PepsolCategory::orderBy('id')->get();
        $types = PepsolType::orderBy('id')->get();
        $names = PepsolName::orderBy('name')->get();
        $topics = PepsolTopic::orderBy('id')->get();

        return view('leader.pepsol.edit', compact('pepsol', 'firstLesson', 'categories', 'types', 'names', 'topics'));
    }

    public function update(SaveLessonRequest $request, $id)
    {
        $pepsol = Pepsol::findOrFail($id);

        $lesson = $request->filled('lesson_id')
            ? $pepsol->lessons()->findOrFail($request->input('lesson_id'))
            : $pepsol->lessons()->orderBy('id')->first();

        $newFiles = [];
        $oldFiles = [];

        try {
            DB::transaction(function () use ($request, $pepsol, $lesson, &$newFiles, &$oldFiles) {
                $pepsol->update([
                    'pepsol_category_id' => $request->category,
                    'pepsol_type_id' => $request->type,
                    'description' => $request->description,
                    'guidelines' => $request->guidelines,
                    'orientation' => $request->orientation,
                    'status' => $request->status,
                ]);

                $cover = $lesson?->image;

                if ($cover && ($request->boolean('remove_lesson_cover') || $request->hasFile('lesson_cover'))) {
                    $oldFiles[] = $cover;
                    $cover = null;
                }

                if ($request->hasFile('lesson_cover')) {
                    $newFiles[] = $cover = PublicImage::store($request->file('lesson_cover'), self::COVERS);
                }

                $data = $this->lessonData($request) + ['image' => $cover];

                if ($lesson) {
                    $lesson->update($data);
                } else {
                    $lesson = $pepsol->lessons()->create($data);
                }

                $this->updateParts($lesson, $request->input('existing_parts', []));
                $this->addParts($lesson, $request->input('new_parts', []), $request->file('new_parts', []), $newFiles);
            });
        } catch (\Throwable $e) {
            return $this->failed($e, $newFiles, 'The module could not be updated. Your entries are still here, so please try again.');
        }

        $this->deleteUnusedFiles($oldFiles);

        return redirect()->route('leader.pepsol.index')
            ->with('success', 'Discipleship module updated successfully!');
    }

    public function destroy($id)
    {
        $pepsol = Pepsol::with('lessons.parts.blocks')->findOrFail($id);
        $lessonIds = $pepsol->lessons->pluck('id');

        // The database deletes the members' progress and quiz results together with the lessons.
        $used = PepsolUserLessonProgress::whereIn('pepsol_lesson_id', $lessonIds)->exists()
            || PepsolUserQuizAttempt::whereHas('quiz', fn($query) => $query->whereIn('pepsol_lesson_id', $lessonIds))->exists();

        if ($used) {
            return redirect()->route('leader.pepsol.index')
                ->with('error', 'Members have already studied this module, so deleting it would erase their progress and quiz results. Set it to Draft to hide it instead.');
        }

        $files = $pepsol->lessons->pluck('image')
            ->merge($pepsol->lessons->flatMap->parts->flatMap->blocks->pluck('media'))
            ->filter()
            ->all();

        DB::transaction(function () use ($pepsol) {
            $pepsol->lessons()->delete();
            $pepsol->delete();
        });

        $this->deleteUnusedFiles($files);

        return redirect()->route('leader.pepsol.index')
            ->with('success', 'Discipleship module deleted successfully!');
    }

    private function lessonData(Request $request): array
    {
        return [
            'pepsol_name_id' => $request->pepsol_name_id,
            'pepsol_topic_id' => $request->pepsol_topic_id,
            'title' => $request->lesson_title,
            'subtitle' => $request->lesson_subtitle,
            'summary' => $request->lesson_summary,
        ];
    }

    /**
     * Add sections with their blocks. A block can also be an image, sent as the "content" file.
     */
    private function addParts(PepsolLesson $lesson, array $parts, array $files, array &$newFiles): void
    {
        foreach ($parts as $partKey => $partData) {
            $part = $lesson->parts()->create(['part_key' => $partData['part_key']]);

            foreach ($partData['blocks'] ?? [] as $blockKey => $blockData) {
                $file = $files[$partKey]['blocks'][$blockKey]['content'] ?? null;
                $media = null;

                if ($file && str_starts_with((string) $file->getMimeType(), 'image/')) {
                    $newFiles[] = $media = PublicImage::store($file, self::BLOCKS);
                }

                $part->blocks()->create($this->blockData($blockData) + ['media' => $media]);
            }
        }
    }

    /**
     * Save the sections that were already there, and delete the sections and blocks removed on the page.
     */
    private function updateParts(PepsolLesson $lesson, array $parts): void
    {
        $lesson->parts()->whereNotIn('id', array_keys($parts))->delete();

        foreach ($lesson->parts()->get() as $part) {
            $partData = $parts[$part->id];
            $blocks = $partData['blocks'] ?? [];

            $part->update(['part_key' => $partData['part_key']]);
            $part->blocks()->whereNotIn('id', array_keys($blocks))->delete();

            foreach ($part->blocks()->get() as $block) {
                $block->update($this->blockData($blocks[$block->id]));
            }

            foreach ($partData['new_blocks'] ?? [] as $blockData) {
                $part->blocks()->create($this->blockData($blockData));
            }
        }
    }

    private function blockData(array $data): array
    {
        return [
            'block_type' => $data['block_type'],
            'content' => $data['content'] ?? null,
            'reference' => $data['reference'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }

    private function failed(\Throwable $e, array $newFiles, string $message)
    {
        report($e);
        array_map(PublicImage::delete(...), $newFiles);

        return back()->withErrors(['error' => $message])->withInput();
    }

    /**
     * Lessons added by the seeders can share one picture, so keep a file that is still in use.
     */
    private function deleteUnusedFiles(array $files): void
    {
        foreach ($files as $file) {
            if (!PepsolLesson::where('image', $file)->exists() && !PepsolLessonBlock::where('media', $file)->exists()) {
                PublicImage::delete($file);
            }
        }
    }
}
