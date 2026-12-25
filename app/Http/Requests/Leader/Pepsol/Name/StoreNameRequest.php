<?php

namespace App\Http\Requests\Leader\Pepsol\Name;

use Illuminate\Foundation\Http\FormRequest;

class StoreNameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:pepsol_names,name',
            'code' => 'required|string|max:255|unique:pepsol_names,code',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ];
    }
}
