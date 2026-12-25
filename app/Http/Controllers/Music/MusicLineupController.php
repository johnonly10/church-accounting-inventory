<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Controller;
use App\Http\Requests\Music\StoreMusicLineupRequest;
use App\Http\Services\Music\MusicLineupService;
use App\Models\Music\MusicEvent;

class MusicLineupController extends Controller
{
    public function update(StoreMusicLineupRequest $request, MusicEvent $event, MusicLineupService $lineupService)
    {
        $lineupService->save($event, $request->validated('songs') ?? []);

        return redirect()->route('music.events.show', $event)->with('success', 'Lineup Successfully Saved');
    }
}
