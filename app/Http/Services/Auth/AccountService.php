<?php

namespace App\Http\Services\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountService
{
    /**
     * Anyone who registers is a member.
     */
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'roletype' => 'MEMBER',
        ]);

        event(new Registered($user));

        return $user;
    }

    /**
     * The account for a Google sign-in, created as a member the first time.
     */
    public function findOrCreateFromGoogle($googleUser): User
    {
        return User::where('email', $googleUser->getEmail())->first()
            ?? User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(24)),
                'email_verified_at' => now(),
                'roletype' => 'MEMBER',
            ]);
    }

    /**
     * Returns one of the Password status constants.
     */
    public function resetPassword(array $data): string
    {
        return Password::reset($data, function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        });
    }
}
