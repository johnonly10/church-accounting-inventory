<?php

namespace App\Http\Requests\Shared\Profile;

use App\Http\Services\Shared\ProfileService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * People can only change their own profile. A pastor can change anyone's.
     */
    public function authorize(ProfileService $profiles): bool
    {
        $profiles->ensureCanEdit($this->user(), $this->route('profile'));

        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => 'nullable|exists:departments,id',
            'leader_id' => 'nullable|exists:leaders,id',
            'ministry_id' => 'nullable|exists:ministries,id',
            'position_id' => 'nullable|exists:positions,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
