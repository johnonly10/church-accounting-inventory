<?php

namespace App\Http\Requests\Shared\Seating;

use Illuminate\Foundation\Http\FormRequest;

class MarkSeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('seatingPlan')->isOpenTo($this->user());
    }

    public function rules(): array
    {
        return [
            'row' => 'required|integer|min:0',
            'seat' => 'required|integer|min:1',
            'occupied' => 'required|boolean',
            'version' => 'required|integer',
        ];
    }
}
