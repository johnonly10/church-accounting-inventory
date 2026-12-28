<?php

namespace App\Http\Requests\Leader\Pepsol\Name;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('pepsol_name')->id;

        return [
            'name' => 'required|string|max:255|unique:pepsol_names,name,' . $id,
            'code' => 'required|string|max:255|unique:pepsol_names,code,' . $id,
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ];
    }
}
