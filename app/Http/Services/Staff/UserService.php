<?php

namespace App\Http\Services\Staff;

use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\Staff\Position;
use App\Models\User;
use Illuminate\Http\Request;

class UserService
{
    public function getPaginateUser(Request $request)
    {
        $query = User::with(['ministry', 'leader']);
        $query = $this->applyFilter($query, $request);
        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function applyFilter($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    /**
     * The lists on the create and edit forms.
     */
    public function formOptions(): array
    {
        return [
            'departments' => Department::orderBy('name')->get(),
            'leaders' => Leader::orderBy('name')->get(),
            'ministries' => Ministry::orderBy('name')->get(),
            'positions' => Position::orderBy('name')->get(),
        ];
    }

    /**
     * Accounts added by staff are always staff accounts.
     */
    public function create(array $data): User
    {
        return User::create($data + ['roletype' => 'STAFF']);
    }

    public function update(User $user, array $data): void
    {
        $this->ensureEditable($user);

        $user->update($data);
    }

    /**
     * Staff can assign everyone else, but a pastor's account is not theirs to change.
     */
    public function ensureEditable(User $user): void
    {
        abort_if($user->roletype === 'PASTOR', 403, 'Staff cannot edit a pastor account.');
    }
}
