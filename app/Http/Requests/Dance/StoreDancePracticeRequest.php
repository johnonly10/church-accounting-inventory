<?php

namespace App\Http\Requests\Dance;

use App\Http\Requests\Shared\Ministry\PracticeRequest;
use App\Models\Dance\DancePractice;

class StoreDancePracticeRequest extends PracticeRequest
{
    protected function model(): string
    {
        return DancePractice::class;
    }
}
