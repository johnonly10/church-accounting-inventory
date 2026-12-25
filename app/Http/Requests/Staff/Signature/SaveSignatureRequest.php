<?php

namespace App\Http\Requests\Staff\Signature;

use Illuminate\Foundation\Http\FormRequest;

class SaveSignatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id',
            'is_active' => 'boolean',
        ];
    }
}
