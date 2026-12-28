<?php

namespace App\Http\Requests\Pastor\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // Pastors cannot change their own role, so there is always one pastor left who can manage the users.
            'roletype' => $user->is($this->user())
                ? ['sometimes', Rule::in([$user->roletype])]
                : ['required', Rule::in(array_keys(User::getRoleOptions()))],
            // Someone who finds an open computer cannot give away rights or take over an account.
            'current_password' => $this->input('email') !== $user->email || $this->input('roletype', $user->roletype) !== $user->roletype
                ? 'bail|required|string|current_password' : 'nullable',
            'department_id' => 'nullable|exists:departments,id',
            'leader_id' => 'nullable|exists:leaders,id',
            'ministry_id' => 'nullable|exists:ministries,id',
            'position_id' => 'nullable|exists:positions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Type your own password to change a role or an email address.',
            'current_password.current_password' => 'This is not your own password.',
            'email.unique' => 'This email is already taken.',
            'roletype.in' => $this->route('user')->is($this->user())
                ? 'You cannot change your own role. Ask another pastor to do it.'
                : 'Choose one of the roles in the list.',
        ];
    }

    public function attributes(): array
    {
        return ['roletype' => 'role'];
    }
}
