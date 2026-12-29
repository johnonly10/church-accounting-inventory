<?php

namespace App\Http\Requests\Notifications;

use App\Http\Services\Notifications\AnnouncementService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('announcements.send');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['important' => $this->boolean('important')]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
            'audience' => ['required', 'string', Rule::in(array_keys(app(AnnouncementService::class)->audiences()))],
            'important' => 'boolean',
        ];
    }
}
