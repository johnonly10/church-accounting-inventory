<?php

namespace App\Http\Requests\Leader\Events;

class UpdateEventDetailsRequest extends StoreEventsRequest
{
    public function rules(): array
    {
        return $this->detailRules($this->route('event')->ends_at->toDateTimeString());
    }
}
