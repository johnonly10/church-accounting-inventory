<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\Ministry\MinistryMemberService;
use App\Models\Shared\MinistryApplication;
use App\Models\Staff\Ministry;
use Illuminate\Support\Collection;

class MusicMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'MUSIC';
    }

    /**
     * Names by id with what they sing or play, from the application they were accepted with.
     */
    public function musicians(): Collection
    {
        $parts = MinistryApplication::where('ministry_id', Ministry::forRole('MUSIC')->id)
            ->where('status', 'accepted')
            ->whereNotNull('part')
            ->orderBy('id')
            ->pluck('part', 'user_id');

        return $this->options()->map(fn($name, $id) => $name . (isset($parts[$id]) ? " ({$parts[$id]})" : ''));
    }
}
