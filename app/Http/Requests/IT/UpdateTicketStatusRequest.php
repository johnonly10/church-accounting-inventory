<?php

namespace App\Http\Requests\IT;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('changeStatus', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in($this->route('ticket')->nextStatuses($this->user()))],
            'remarks' => 'nullable|required_if:status,waiting|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'The ticket cannot move to this status now. Someone may have changed it already.',
            'remarks.required_if' => 'Write what you need to know.',
        ];
    }

    public function attributes(): array
    {
        return ['remarks' => 'note'];
    }
}
