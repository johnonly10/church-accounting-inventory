<?php

namespace App\Http\Requests\Shared\Seating;

use Illuminate\Foundation\Http\FormRequest;

class MarkSeatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->route('seatingPlan')->isOpenTo($this->user());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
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
