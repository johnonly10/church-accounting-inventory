<?php

namespace App\Http\Requests\Staff\Revenue;

use Illuminate\Foundation\Http\FormRequest;

class StoreRevenueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'collection_date' => ['required', 'date_format:Y-m-d'],
            'revenue_type_id' => ['required', 'integer', 'exists:revenue_types,id'],
            'beneficiary' => ['required', 'in:pastor,general'],
            'payment_method' => ['required', 'in:online,cash'],

            'revenues' => ['required', 'array', 'min:1'],
            'revenues.*.name' => ['nullable', 'string', 'max:255'],
            'revenues.*.amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ];
    }

    public function attributes(): array
    {
        return [
            'revenue_type_id' => 'revenue type',
            'revenues.*.name' => 'name',
            'revenues.*.amount' => 'amount',
        ];
    }
}
