<?php

namespace App\Http\Requests\Staff\Leader;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nickname' => 'required|string|max:255',
            'cell_name' => 'required|string|max:255',
        ];
    }
}
