<?php

namespace App\Http\Requests\Privacy;

use App\Models\Privacy\PrivacyRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrivacyRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // The name and email of a signed-in person come from the account.
        $guest = $this->user() ? 'nullable' : 'required';

        return [
            'type' => ['required', 'string', Rule::in(array_keys(PrivacyRequest::TYPES))],
            'name' => [$guest, 'string', 'max:255'],
            'email' => [$guest, 'string', 'email', 'max:255'],
            'details' => 'required|string|min:10|max:3000',
        ];
    }

    public function attributes(): array
    {
        return ['type' => 'kind of request', 'details' => 'request'];
    }
}
