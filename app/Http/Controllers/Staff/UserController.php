<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\User\StoreUserRequest;
use App\Http\Requests\Staff\User\UpdateUserRequest;
use App\Http\Services\Staff\UserService;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(Request $request)
    {
        $users = $this->userService->getPaginateUser($request);

        return view('staff.users.index', compact('users'));
    }

    public function create()
    {
        return view('staff.users.create', $this->userService->formOptions());
    }

    public function store(StoreUserRequest $request)
    {
        $this->userService->create($request->validated());

        return redirect()->route('staff.users.index')->with('success', 'User Created Successfully');
    }

    public function edit(User $user)
    {
        $this->userService->ensureEditable($user);

        return view('staff.users.edit', compact('user') + $this->userService->formOptions());
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->userService->update($user, $request->validated());

        return redirect()->route('staff.users.index')->with('success', 'User Updated Successfully');
    }
}
