<?php

namespace App\Http\Requests\Staff\Report;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'payment_method' => ['nullable', 'in:online,cash'],
            'paid' => ['nullable', 'in:online,cash'],
            'revenue_type_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * A report opened without dates shows the current month.
     * Dates that are present but empty mean "all dates".
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('date_from') && ! $this->has('date_to')) {
            $now = Carbon::now('Asia/Manila');

            $this->merge([
                'date_from' => $now->copy()->startOfMonth()->toDateString(),
                'date_to' => $now->copy()->endOfMonth()->toDateString(),
            ]);

            return;
        }

        $from = $this->input('date_from');
        $to = $this->input('date_to');

        if (is_string($from) && is_string($to) && $from !== '' && $to !== '' && $from > $to) {
            $this->merge(['date_from' => $to, 'date_to' => $from]);
        }
    }

    /**
     * The filters in use, ready to pass to the report service and to the PDF link.
     */
    public function filters(): array
    {
        return array_merge(
            array_fill_keys(array_keys($this->rules()), null),
            $this->validated()
        );
    }

    /**
     * The same filters for links. Empty values are kept, so "all dates" is not read as "this month".
     */
    public function linkQuery(): array
    {
        return array_map(fn($value) => $value ?? '', $this->filters());
    }

    protected function failedValidation(Validator $validator): void
    {
        abort(422, 'These report filters are not valid.');
    }
}
