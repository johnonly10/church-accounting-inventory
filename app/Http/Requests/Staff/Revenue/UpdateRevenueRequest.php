<?php

namespace App\Http\Requests\Staff\Revenue;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRevenueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'collection_date' => ['required', 'date_format:Y-m-d'],
            'name' => ['nullable', 'string', 'max:255'],
            'revenue_type_id' => ['required', 'integer', 'exists:revenue_types,id'],
            'beneficiary' => ['required', 'in:pastor,general'],
            'payment_method' => ['required', 'in:online,cash'],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ];
    }

    public function attributes(): array
    {
        return ['revenue_type_id' => 'revenue type'];
    }
}
