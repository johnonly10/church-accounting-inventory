<?php

namespace App\Http\Requests\Pastor\User;

use App\Http\Requests\Staff\User\StoreUserRequest as StaffStoreUserRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * The same form staff use, plus the role. Not every role has a position.
 */
class StoreUserRequest extends StaffStoreUserRequest
{
    public function rules(): array
    {
        return [
            'roletype' => ['required', Rule::in(array_keys(User::getRoleOptions()))],
            'position_id' => 'nullable|exists:positions,id',
            'current_password' => $this->input('roletype') !== 'MEMBER' ? 'bail|required|string|current_password' : 'nullable',
        ] + parent::rules();
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Type your own password to add an account for the back office.',
            'current_password.current_password' => 'This is not your own password.',
        ] + parent::messages();
    }

    public function attributes(): array
    {
        return ['roletype' => 'role'];
    }
}
