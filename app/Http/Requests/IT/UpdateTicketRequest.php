<?php

namespace App\Http\Requests\IT;

use App\Models\IT\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('ticket'));
    }

    public function rules(): array
    {
        $people = User::withPermission('tickets.manage')->pluck('id')->push($this->route('ticket')->assigned_to)->filter();

        return [
            'priority' => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
            'assigned_to' => ['nullable', 'integer', Rule::in($people)],
        ];
    }

    public function messages(): array
    {
        return ['assigned_to.in' => 'Choose someone from the IT team.'];
    }
}
