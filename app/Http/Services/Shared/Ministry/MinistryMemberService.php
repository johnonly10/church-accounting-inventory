<?php

namespace App\Http\Services\Shared\Ministry;

use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * The people of a ministry. Each ministry extends this and names its role.
 */
abstract class MinistryMemberService
{
    abstract public function role(): string;

    public function getPaginatedMembers(Request $request)
    {
        return User::servingIn($this->role())
            ->with(['department', 'leader'])
            ->when($request->filled('search'), fn($query) => $query
                ->where(fn($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%")))
            ->orderBy('name')
            // People with the same name keep their place, so nobody is on two pages.
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function count(): int
    {
        return User::servingIn($this->role())->count();
    }

    /**
     * Names by id, for the lists on forms. Someone who is already chosen stays in the list.
     */
    public function options(?User $current = null)
    {
        return User::servingIn($this->role())->orWhere('id', $current?->id)->orderBy('name')->pluck('name', 'id');
    }

    /**
     * Take someone out of the ministry. Their account and their history stay.
     */
    public function remove(User $user): void
    {
        abort_unless($this->canRemove($user), 403, 'This person is not a member of your ministry.');

        $user->update(['ministry_id' => null]);
    }

    /**
     * Only members. The role of an admin is changed by the pastor.
     */
    public function canRemove(User $user): bool
    {
        return $user->roletype === 'MEMBER' && $user->ministry_id === Ministry::forRole($this->role())->id;
    }
}
