<?php

namespace App\Http\Services\Media;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\Media\MediaTask;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class MediaTaskService
{
    public function __construct(private SiteNotifier $notifier) {}

    public function getPaginatedTasks(Request $request)
    {
        return MediaTask::with(['event', 'user'])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('title', 'like', "%{$request->search}%")
                ->orWhereHas('user', fn($user) => $user->where('name', 'like', "%{$request->search}%"))))
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            ->byUrgency()
            ->paginate(10)
            ->withQueryString();
    }

    public function urgent(int $limit = 5): Collection
    {
        return MediaTask::unfinished()->with('user')->byUrgency()->limit($limit)->get();
    }

    public function countUnfinished(): int
    {
        return MediaTask::unfinished()->count();
    }

    public function create(array $data): MediaTask
    {
        $task = MediaTask::create($data);
        $this->tell($task);

        return $task;
    }

    public function update(MediaTask $task, array $data): void
    {
        $task->update($data);

        if ($task->wasChanged('user_id')) {
            $this->tell($task);
        }
    }

    private function tell(MediaTask $task): void
    {
        $this->notifier->tell(fn() => User::whereKey($task->user_id)->get(), fn(User $user) => new Notice('ministry', "Media task: {$task->title}",
            ($task->due_at ? 'Finish before ' . $task->due_at->format('l, F j, g:i A') . '. ' : '') . 'Thank you for your help!', Notice::schedule($user), "media-task.{$task->id}"), Auth::user());
    }

    public function delete(MediaTask $task): void
    {
        $task->delete();
    }

    public function forUser(User $user): Collection
    {
        return MediaTask::unfinished()->with('event')->where('user_id', $user->id)->byUrgency()->get();
    }
}
