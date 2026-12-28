<?php

namespace App\Http\Requests\Leader\Events;

class UpdateEventDetailsRequest extends StoreEventsRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->detailRules($this->route('event')->ends_at->toDateTimeString());
    }
}
