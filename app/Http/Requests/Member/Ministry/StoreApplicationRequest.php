<?php

namespace App\Http\Requests\Member\Ministry;

use App\Models\Music\MusicAssignment;
use App\Models\Staff\Ministry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ministries = Ministry::withApplications();

        return [
            'ministry_id' => ['required', Rule::in($ministries->pluck('id'))],
            // Only musicians choose what they sing or play.
            'part' => ['exclude_unless:ministry_id,' . $ministries->firstWhere('roletype', 'MUSIC')->id, 'required', Rule::in(MusicAssignment::parts())],
            'contact_number' => 'required|string|max:50',
            'reason' => 'required|string|max:2000',
            'experience' => 'nullable|string|max:2000',
        ];
    }

    public function attributes(): array
    {
        return ['ministry_id' => 'ministry', 'part' => 'instrument or voice'];
    }
}
