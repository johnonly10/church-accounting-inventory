<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

/**
 * The link in the email. It also works on a phone where nobody is signed in.
 */
class VerifyEmailController extends Controller
{
    public function __invoke(Request $request, int $id, string $hash)
    {
        $user = User::find($id);

        abort_unless($user && hash_equals(hash('sha256', $user->getEmailForVerification()), $hash), 403);

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $message = 'Thank you! Your email address is confirmed.';

        return $request->user()
            ? redirect()->route($user->is($request->user()) ? $user->homeRoute() : 'home')->with('success', $message)
            : redirect()->route('login')->with('status', $message . ' Please sign in.');
    }
}
