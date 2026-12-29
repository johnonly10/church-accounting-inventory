<?php

namespace App\Http\Requests\IT;

use App\Models\IT\SupportTicket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    // Pictures and documents up to 5 MB. Both the name and the content are checked
    public const FILE_RULES = ['nullable', 'file', 'max:5120', 'extensions:jpg,jpeg,png,webp,gif,pdf,txt,doc,docx', 'mimes:jpg,jpeg,png,webp,gif,pdf,txt,doc,docx'];

    public const FILE_MESSAGES = [
        'attachment.max' => 'The file can be up to 5 MB.',
        'attachment.mimes' => 'Choose a picture, PDF, Word or text file.',
        'attachment.extensions' => 'Choose a picture, PDF, Word or text file.',
        'attachment.uploaded' => 'The file could not be uploaded. Try a smaller one.',
    ];

    public function authorize(): bool
    {
        return $this->user()->can('tickets.create');
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string|max:255',
            'category' => ['required', Rule::in(array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
            'affected_module' => ['required', Rule::in(array_keys(SupportTicket::MODULES))],
            'description' => 'required|string|max:5000',
            'attachment' => self::FILE_RULES,
        ];
    }

    public function messages(): array
    {
        return self::FILE_MESSAGES;
    }

    public function attributes(): array
    {
        return ['affected_module' => 'part of the website'];
    }
}
