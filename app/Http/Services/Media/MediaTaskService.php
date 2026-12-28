<?php

namespace App\Http\Services\Media;

use App\Models\Media\MediaTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MediaTaskService
{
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
        return MediaTask::create($data);
    }

    public function update(MediaTask $task, array $data): void
    {
        $task->update($data);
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
