<?php

namespace App\Http\Requests\Staff\Revenue\RevenueType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRevenueTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:revenue_types,name,' . $this->route('revenue_type')->id
        ];
    }
}
