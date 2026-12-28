<?php

namespace App\Http\Requests\Member\Ministry;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * The controller checks whose task it is.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['status' => 'required|in:in_progress,done'];
    }
}
