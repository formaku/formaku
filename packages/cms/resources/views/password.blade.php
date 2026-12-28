@extends('formaku::layout', ['title' => $text['set_password']])

@section('content')
    <form method="post" action="{{ $reset ? '/reset-password' : '/forgot-password' }}" class="portal auth-card panel-card">
        @csrf
        @include('formaku::account-heading', ['heading' => $text['set_password']])
        @if (session('status'))
            <p role="status" class="text-success">{{ session('status') }}</p>
        @elseif (! $reset)
            <p class="text-base-content/70">{{ $text['reset_intro'] }}</p>
        @endif
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">{{ $text['email'] }}</span>
            <input class="input w-full" name="email" type="email" autocomplete="username" value="{{ old('email', request('email')) }}" required>
        </label>
        @if ($reset)
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="new-password" class="field-label">{{ $text['new_password'] }}</label>
                <input id="new-password" class="input w-full" name="password" type="password" autocomplete="new-password"
                    minlength="12" aria-describedby="new-password-hint" required>
                <p id="new-password-hint" class="mt-1 text-sm text-base-content/70">{{ $text['password_hint'] }}</p>
            </div>
            <label>
                <span class="field-label">{{ $text['repeat_password'] }}</span>
                <input class="input w-full" name="password_confirmation" type="password" autocomplete="new-password" required>
            </label>
        @endif
        <button class="btn btn-primary w-full">{{ $reset ? $text['change_password'] : $text['send_instructions'] }}</button>
        <a href="/login" class="link link-hover text-sm">{{ $text['back_to_sign_in'] }}</a>
    </form>
@endsection
