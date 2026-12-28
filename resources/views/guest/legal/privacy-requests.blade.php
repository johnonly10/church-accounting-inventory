@extends('layouts.guest')

@section('content')
    <x-legal.page title="Data Privacy Requests">
        <p>Use this form to ask about your own personal information, or that of your child. It is free. We will first make sure that the request really comes from you,
            so nobody else can get your information. We never ask for your password.</p>

        @if (session('sent'))
            <p class="legal-sent" role="status">{{ session('sent') }}</p>
        @endif

        <form action="{{ route('privacy-requests.store') }}" method="POST" class="legal-form">
            @csrf
            <div>
                <label for="type">What would you like to ask?</label>
                <select id="type" name="type" required @error('type') aria-invalid="true" @enderror>
                    <option value="">Choose</option>
                    @foreach (\App\Models\Privacy\PrivacyRequest::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')<p class="legal-error">{{ $message }}</p>@enderror
            </div>

            @if ($user)
                <p>We will write to <strong>{{ $user->email }}</strong>, the address of your account.</p>
            @else
                @foreach (['name' => ['Your name', 'text', 'name'], 'email' => ['Your email address', 'email', 'email']] as $field => [$label, $kind, $auto])
                    <div>
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $kind }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" maxlength="255" autocomplete="{{ $auto }}" required @error($field) aria-invalid="true" @enderror>
                        @error($field)<p class="legal-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            @endif

            <div>
                <label for="details">Your request</label>
                <textarea id="details" name="details" rows="6" minlength="10" maxlength="3000" required @error('details') aria-invalid="true" @enderror>{{ old('details') }}</textarea>
                @error('details')<p class="legal-error">{{ $message }}</p>@enderror
                <small>Please do not send copies of IDs or medical papers here. We will tell you if we need something.</small>
            </div>

            <button type="submit">Send request</button>
        </form>

        @if ($mine->isNotEmpty())
            <h2>Your requests</h2>
            <div class="legal-table">
                <table>
                    <thead><tr><th>Number</th><th>Request</th><th>Sent</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($mine as $item)
                            <tr><td>{{ $item->reference }}</td><td>{{ $item->typeLabel() }}</td><td>{{ $item->created_at->format('M j, Y') }}</td><td>{{ $item->statusLabel() }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h2>What happens next</h2>
        <ul>
            <li>Without an account, you first confirm the request with a link in your email.</li>
            <li>A pastor or the Data Protection Officer looks at it and answers you within <x-legal.confirm what="number of days, checked with the Data Protection Officer" />.</li>
            <li>If we cannot do what you ask, for example because a law tells us to keep a record, we will say why.</li>
            <li>You can always turn to the National Privacy Commission: <a href="https://privacy.gov.ph" rel="noopener" target="_blank">privacy.gov.ph</a>.</li>
        </ul>
    </x-legal.page>
@endsection
