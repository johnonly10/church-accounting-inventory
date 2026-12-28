<?php

namespace App\Http\Requests\Leader\Pepsol\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:pepsol_categories,code,' . $this->route('pepsol_category')->id,
        ];
    }
}
