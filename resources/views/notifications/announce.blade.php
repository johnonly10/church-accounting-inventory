@extends('layouts.' . strtolower(auth()->user()->roletype))

@section('content')
    <div class="nt-page nt-page--narrow">
        <h1 class="nt-page__title">New announcement</h1>
        <p class="nt-page__intro">People see it in the bell on the website right away, or the next time they sign in. No email is sent.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('announcements.store') }}" method="POST" class="nt-form" data-confirm="Send this announcement?"
            data-confirm-text="It cannot be taken back after it is sent." data-confirm-button="Send">
            @csrf
            <label for="audience">Who should get it?</label>
            <select name="audience" id="audience" class="form-control" required>
                @foreach ($audiences as $value => $label)
                    <option value="{{ $value }}" @selected(old('audience') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" maxlength="100" required>

            <label for="message">Message</label>
            <textarea name="message" id="message" class="form-control" rows="5" maxlength="1000" required>{{ old('message') }}</textarea>

            <label class="nt-check"><input type="checkbox" name="important" value="1" @checked(old('important'))> This is important</label>

            <button type="submit" class="nt-button nt-button--primary">Send announcement</button>
        </form>
    </div>
@endsection
