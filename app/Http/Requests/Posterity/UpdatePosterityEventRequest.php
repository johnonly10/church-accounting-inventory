<?php

namespace App\Http\Requests\Posterity;

class UpdatePosterityEventRequest extends StorePosterityEventRequest
{
    /**
     * The capacity cannot be lower than the children who are already registered.
     */
    public function rules(): array
    {
        $registered = max(1, $this->route('event')->registrations()->active()->count());

        return ['capacity' => "nullable|integer|min:{$registered}|max:10000"] + parent::rules();
    }

    public function messages(): array
    {
        return parent::messages() + ['capacity.min' => 'There are already :min children registered.'];
    }
}
