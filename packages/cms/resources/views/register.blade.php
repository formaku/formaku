@extends('formaku::layout', ['title' => $text['create_account']])

@section('content')
    <form method="post" class="portal auth-card panel-card">
        @csrf
        @include('formaku::account-heading', ['heading' => $text['create_account']])
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">{{ $text['name'] }}</span>
            <input class="input w-full" name="name" autocomplete="name" value="{{ old('name') }}" required>
        </label>
        <label>
            <span class="field-label">{{ $text['email'] }}</span>
            <input class="input w-full" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
        </label>
        <div>
            <label for="register-password" class="field-label">{{ $text['password'] }}</label>
            <input id="register-password" class="input w-full" name="password" type="password" autocomplete="new-password"
                minlength="12" aria-describedby="register-password-hint" required>
            <p id="register-password-hint" class="mt-1 text-sm text-base-content/70">{{ $text['password_hint'] }}</p>
        </div>
        <label>
            <span class="field-label">{{ $text['repeat_password'] }}</span>
            <input class="input w-full" name="password_confirmation" type="password" autocomplete="new-password" required>
        </label>
        <button class="btn btn-primary w-full">{{ $text['create_account'] }}</button>
        <a href="/login" class="link link-hover text-sm">{{ $text['have_account'] }}</a>
    </form>
@endsection
