{{-- Shared by every office role, each with their own layout --}}
@extends('layouts.' . strtolower(auth()->user()->roletype))

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Account Security" home="Profile" :home-route="route('profile.index')" active="Security" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <h2 class="staff-section-title mt-0">Two-step sign-in
                    <span class="staff-tag {{ $enabled ? 'staff-tag--primary' : '' }}">{{ $enabled ? 'On' : 'Off' }}</span>
                </h2>
                <p class="staff-form-note">After your password, the site asks for a code from an app on your phone. Someone who finds out your password still cannot get in.</p>

                @if ($recoveryCodes)
                    <div class="staff-message" role="status">
                        <strong>Your recovery codes.</strong> Write them down and keep them safe, away from your phone. Each one works once. They are shown only now.
                        <ul class="mt-2 mb-0" style="columns: 2; font-family: monospace; font-size: 16px;">
                            @foreach ($recoveryCodes as $code)
                                <li>{{ $code }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($waiting)
                    <ol class="mt-3">
                        <li>Install an authenticator app, such as Google Authenticator or Microsoft Authenticator.</li>
                        <li>Scan this picture with the app.</li>
                        <li>Type the 6-digit code that the app shows.</li>
                    </ol>
                    <div class="my-3" role="img" aria-label="QR code for your authenticator app">{!! $user->twoFactorQrCodeSvg() !!}</div>
                    <p class="staff-hint">Cannot scan it? Type this key in the app: <strong style="word-break: break-all;">{{ \Laravel\Fortify\Fortify::currentEncrypter()->decrypt($user->two_factor_secret) }}</strong></p>

                    <form action="{{ route('security.two-factor.confirm') }}" method="POST">
                        @csrf
                        <div class="staff-form-grid">
                            <div class="staff-field">
                                <label class="form-label" for="code">Code from the app</label>
                                <input type="text" id="code" name="code" inputmode="numeric" maxlength="50" autocomplete="one-time-code" required
                                    class="form-control @if ($errors->confirmTwoFactorAuthentication->has('code') || $errors->has('code')) is-invalid @endif">
                                @if ($errors->confirmTwoFactorAuthentication->has('code') || $errors->has('code'))
                                    <div class="invalid-feedback">This code is not right. Use the newest code in your app.</div>
                                @endif
                            </div>
                        </div>
                        <div class="staff-form-actions">
                            <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Turn on</button>
                        </div>
                    </form>
                @else
                    <form method="POST" action="{{ route('security.two-factor.enable') }}" class="mt-3">
                        @csrf
                        <div class="staff-form-grid">
                            <div class="staff-field">
                                <label class="form-label" for="confirm_password">Your current password</label>
                                <input type="password" id="confirm_password" name="confirm_password" autocomplete="current-password" required
                                    class="form-control @error('confirm_password', 'confirm') is-invalid @enderror">
                                @error('confirm_password', 'confirm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="staff-hint">You only use Google to sign in? Choose a password first: sign out, then use "Forgot password".</small>
                            </div>
                        </div>
                        <div class="staff-form-actions">
                            @if ($enabled)
                                <button type="submit" class="staff-btn staff-btn--primary" formaction="{{ route('security.two-factor.recovery-codes') }}"><i class="fas fa-key"></i> New recovery codes</button>
                                @unless ($user->mustUseTwoFactor())
                                    <button type="submit" class="staff-btn staff-btn--plain" formaction="{{ route('security.two-factor.disable') }}">Turn off</button>
                                @endunless
                            @else
                                <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-shield-halved"></i> Set up</button>
                            @endif
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <form action="{{ route('security.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <h2 class="staff-section-title mt-0">Change password</h2>
                    <div class="staff-form-grid">
                        @foreach (['current_password' => ['Current password', 'current-password'], 'password' => ['New password', 'new-password'], 'password_confirmation' => ['Type the new password again', 'new-password']] as $field => [$label, $auto])
                            <div class="staff-field">
                                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                                <input type="password" id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $auto }}" required
                                    class="form-control @error($field, 'password') is-invalid @enderror">
                                @error($field, 'password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                    <p class="staff-hint mt-2">At least 8 characters, with letters and numbers.</p>
                    <div class="staff-form-actions">
                        <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Change password</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($signIns->isNotEmpty())
            <div class="white_card staff-card mb_30">
                <div class="white_card_body">
                    <h2 class="staff-section-title mt-0">Your last sign-ins</h2>
                    <table class="table">
                        <thead><tr><th>When</th><th>Device</th><th>Internet address</th></tr></thead>
                        <tbody>
                        @foreach ($signIns as $signIn)
                            <tr>
                                <td class="name">{{ $signIn->created_at->format('M j, Y, g:i A') }}</td>
                                <td>{{ $signIn->details['device'] ?? 'Unknown' }}</td>
                                <td>{{ $signIn->ip_address }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <x-sweet-alert entity="Account" />
    </div>
@endsection
