<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\TwoFactorCodeRequest;
use App\Http\Requests\Member\Profile\UpdatePasswordRequest;
use App\Http\Requests\Security\ConfirmPasswordRequest;
use App\Http\Services\Auth\TwoFactorService;
use App\Models\Security\AuditLog;
use Illuminate\Http\Request;

/**
 * Password and two-step sign-in of an office account. Every change asks for the current password.
 */
class AccountSecurityController extends Controller
{
    public function __construct(private TwoFactorService $twoFactor) {}

    public function index(Request $request)
    {
        $user = $request->user();

        return view('security.index', [
            'user' => $user,
            'enabled' => $user->hasEnabledTwoFactorAuthentication(),
            // Started, but the first code was not typed yet.
            'waiting' => $user->two_factor_secret && !$user->hasEnabledTwoFactorAuthentication() && $request->session()->has('two_factor_setup'),
            'recoveryCodes' => $request->session()->get('show_recovery_codes') ? $user->recoveryCodes() : [],
            'signIns' => AuditLog::where('user_id', $user->id)->where('action', 'login')->latest('id')->limit(5)->get(),
        ]);
    }

    public function enable(ConfirmPasswordRequest $request)
    {
        abort_if($request->user()->hasEnabledTwoFactorAuthentication(), 409);

        $this->twoFactor->start($request->user());
        $request->session()->put('two_factor_setup', true);

        return redirect()->route('security.index');
    }

    public function confirm(TwoFactorCodeRequest $request)
    {
        abort_unless($request->session()->has('two_factor_setup'), 409);

        $this->twoFactor->confirm($request->user(), $request->validated('code'));
        $request->session()->forget('two_factor_setup');

        return redirect()->route('security.index')->with('show_recovery_codes', true)->with('success', 'Two-step sign-in is on. Save your recovery codes now.');
    }

    public function recoveryCodes(ConfirmPasswordRequest $request)
    {
        abort_unless($request->user()->hasEnabledTwoFactorAuthentication(), 409);

        $this->twoFactor->newRecoveryCodes($request->user());

        return redirect()->route('security.index')->with('show_recovery_codes', true)->with('success', 'Here are your new recovery codes. The old ones do not work anymore.');
    }

    public function disable(ConfirmPasswordRequest $request)
    {
        if ($request->user()->mustUseTwoFactor()) {
            return back()->with('error', 'Your role needs two-step sign-in, so it stays on.');
        }

        $this->twoFactor->stop($request->user());

        return redirect()->route('security.index')->with('success', 'Two-step sign-in is off.');
    }

    public function password(UpdatePasswordRequest $request)
    {
        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return redirect()->route('security.index')->with('success', 'Your password was changed. Other devices are signed out.');
    }
}
