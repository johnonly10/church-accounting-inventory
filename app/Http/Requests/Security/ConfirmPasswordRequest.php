<?php

namespace App\Http\Requests\Security;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPasswordRequest extends FormRequest
{
    protected $errorBag = 'confirm';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['confirm_password' => 'bail|required|string|current_password'];
    }

    public function messages(): array
    {
        return ['confirm_password.current_password' => 'This is not your current password.'];
    }

    public function attributes(): array
    {
        return ['confirm_password' => 'current password'];
    }
}
