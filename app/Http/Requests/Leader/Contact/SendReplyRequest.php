<?php

namespace App\Http\Requests\Leader\Contact;

use Illuminate\Foundation\Http\FormRequest;

class SendReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reply_message' => 'required|string|min:10|max:5000',
        ];
    }
}
