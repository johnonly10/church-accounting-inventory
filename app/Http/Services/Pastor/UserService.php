<?php

namespace App\Http\Services\Pastor;

use App\Http\Services\Staff\UserService as StaffUserService;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Pastors manage every account and choose its role. Lists and search are the same as for staff.
 */
class UserService extends StaffUserService
{
    public function applyFilter($query, Request $request)
    {
        return parent::applyFilter($query, $request)
            ->when($request->filled('roletype'), fn($q) => $q->where('roletype', $request->input('roletype')));
    }

    public function create(array $data): User
    {
        unset($data['current_password']);

        return User::create($data);
    }

    public function update(User $user, array $data): void
    {
        unset($data['current_password']);
        $user->update($data);
    }
}
