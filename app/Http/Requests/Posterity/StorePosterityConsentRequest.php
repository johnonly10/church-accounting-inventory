<?php

namespace App\Http\Requests\Posterity;

use App\Models\Posterity\PosterityConsent;
use Illuminate\Foundation\Http\FormRequest;

class StorePosterityConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [PosterityConsent::class, $this->route('registration')]);
    }

    public function rules(): array
    {
        return [
            'signed_name' => 'required|string|max:255',
            'relationship' => 'required|string|max:100',
            'agree' => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'agree.accepted' => 'Check the box to give your permission.',
        ];
    }

    public function attributes(): array
    {
        return ['signed_name' => 'full name', 'relationship' => 'relationship to the child'];
    }
}
