<?php

namespace App\Http\Requests\IT;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('reply', $this->route('ticket'));
    }

    // Only IT can write internal notes
    protected function prepareForValidation(): void
    {
        if (!$this->user()->can('tickets.manage')) {
            $this->merge(['visibility' => 'public']);
        }
    }

    public function rules(): array
    {
        return [
            'message' => 'required|string|max:5000',
            'visibility' => ['required', Rule::in(['public', 'internal'])],
            'attachment' => StoreTicketRequest::FILE_RULES,
        ];
    }

    public function messages(): array
    {
        return StoreTicketRequest::FILE_MESSAGES;
    }
}
