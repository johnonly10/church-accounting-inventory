<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\Profile\UpdatePasswordRequest;
use App\Http\Requests\Member\Profile\UpdateProfileRequest;
use App\Http\Services\Member\ProfileService;
use Illuminate\Http\Request;

class MProfileController extends Controller
{
    public function __construct(private ProfileService $profileService) {}

    public function index(Request $request)
    {
        $tab = $request->query('tab');

        return view('member.profile.index', $this->profileService->overview(
            $request->user(),
            is_string($tab) ? $tab : null,
            $request->integer('year'),
        ));
    }

    public function edit(Request $request)
    {
        $user = $request->user()->load('pepsolType');
        $choices = $this->profileService->choices($user);

        return view('member.profile.edit', compact('user', 'choices'));
    }

    /**
     * Save the signed-in member's own profile. The id in the address is not used.
     */
    public function update(UpdateProfileRequest $request)
    {
        $this->profileService->update(
            $request->user(),
            $request->validated(),
            $request->file('profile_image'),
            $request->boolean('remove_image')
        );

        return redirect()->route('member.profiles.index')->with('success', 'Your profile was updated.');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return redirect()->route('member.profiles.index', ['tab' => 'password'])
            ->with('success', 'Your password was changed.');
    }
}
