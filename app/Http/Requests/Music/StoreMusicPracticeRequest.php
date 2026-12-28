<?php

namespace App\Http\Requests\Music;

use App\Http\Requests\Shared\Ministry\PracticeRequest;
use App\Models\Music\MusicPractice;

class StoreMusicPracticeRequest extends PracticeRequest
{
    protected function model(): string
    {
        return MusicPractice::class;
    }
}
