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
        ] + parent::rules();
    }

    public function attributes(): array
    {
        return ['roletype' => 'role'];
    }
}
