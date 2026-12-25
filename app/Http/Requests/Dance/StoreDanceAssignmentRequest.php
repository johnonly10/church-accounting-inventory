<?php

namespace App\Http\Requests\Dance;

use App\Models\Music\MusicEvent;
use App\Models\User;
use Illuminate\Validation\Rule;

class StoreDanceAssignmentRequest extends UpdateDanceAssignmentRequest
{
    public function rules(): array
    {
        return [
            'people' => 'required|array',
            'people.*' => ['integer', 'distinct', Rule::in(User::servingIn('DANCE')->pluck('id'))],
        ] + parent::rules();
    }

    protected function musicEvent(): MusicEvent
    {
        return $this->route('event');
    }
}
