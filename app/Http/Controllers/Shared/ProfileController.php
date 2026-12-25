<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\Profile\UpdateProfileRequest;
use App\Http\Services\Shared\ProfileService;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profileService) {}

    public function index(Request $request)
    {
        $user = $request->user()->load(['department', 'leader', 'ministry', 'position']);

        return view('staff.profile.index', compact('user'));
    }

    public function edit(Request $request, $id)
    {
        $this->profileService->ensureCanEdit($request->user(), $id);
        $user = User::findOrFail($id);

        return view('staff.profile.edit', compact('user') + $this->profileService->formOptions());
    }

    public function update(UpdateProfileRequest $request, $id)
    {
        $this->profileService->update(User::findOrFail($id), $request->validated(), $request->file('profile_image'));

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully!');
    }
}
