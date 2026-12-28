<?php

namespace App\Http\Requests\Media;

use App\Models\Media\MediaTask;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * For a new task and for changes to one.
 */
class StoreMediaTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MediaTask::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'event_id' => 'nullable|integer|exists:events,id',
            'user_id' => ['nullable', Rule::in([...User::servingIn('MEDIA')->pluck('id'), $this->route('task')?->user_id])],
            'due_at' => 'nullable|date',
            'status' => ['required', Rule::in(array_keys(MediaTask::getStatusOptions()))],
        ];
    }

    public function messages(): array
    {
        return ['user_id.in' => 'Choose a person of the media ministry.'];
    }

    public function attributes(): array
    {
        return ['event_id' => 'event', 'user_id' => 'person', 'due_at' => 'last day'];
    }
}
