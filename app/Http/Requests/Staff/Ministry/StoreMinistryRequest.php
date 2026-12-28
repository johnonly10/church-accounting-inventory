<?php

namespace App\Http\Requests\Staff\Ministry;

use Illuminate\Foundation\Http\FormRequest;

class StoreMinistryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:ministries,name'
        ];
    }
}
