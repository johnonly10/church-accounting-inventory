<?php

namespace App\Http\Requests\Leader\Pepsol\Type;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:pepsol_types,code,' . $this->route('pepsol_type')->id,
        ];
    }
}
