<?php

namespace App\Http\Requests\Staff\Expense;

use Illuminate\Foundation\Http\FormRequest;

class SaveExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'paid' => ['required', 'in:online,cash'],
        ];
    }
}
