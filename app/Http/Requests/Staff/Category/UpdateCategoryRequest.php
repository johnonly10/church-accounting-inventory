<?php

namespace App\Http\Requests\Staff\Category;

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
            'code' => 'required|string|max:255|unique:categories,code,' . $this->route('category')->id,
            'type' => 'required|string|in:asset,liability,equity,receipts,expenses,funds',
        ];
    }
}
