<?php

namespace App\Http\Controllers\Pastor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pastor\User\StoreUserRequest;
use App\Http\Requests\Pastor\User\UpdateUserRequest;
use App\Http\Services\Pastor\UserService;
use App\Models\User;
use Illuminate\Http\Request;

class PUserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(Request $request)
    {
        $users = $this->userService->getPaginateUser($request);

        return view('pastor.users.index', compact('users'));
    }

    public function create()
    {
        return view('pastor.users.create', $this->userService->formOptions());
    }

    public function store(StoreUserRequest $request)
    {
        $this->userService->create($request->validated());

        return redirect()->route('pastor.users.index')->with('success', 'User Created Successfully');
    }

    public function edit(User $user)
    {
        return view('pastor.users.edit', compact('user') + $this->userService->formOptions());
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->userService->update($user, $request->validated());

        return redirect()->route('pastor.users.index')->with('success', 'User Updated Successfully');
    }
}
