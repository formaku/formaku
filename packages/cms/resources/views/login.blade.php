@extends('formaku::layout', ['title' => $text['sign_in']])

@section('content')
    <form method="post" action="/login" class="portal auth-card panel-card">
        @csrf
        @include('formaku::account-heading', ['heading' => $text['sign_in']])
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">{{ $text['email'] }}</span>
            <input class="input w-full" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required>
        </label>
        <label>
            <span class="field-label">{{ $text['password'] }}</span>
            <input class="input w-full" name="password" type="password" autocomplete="current-password" required>
        </label>
        <button class="btn btn-primary w-full">{{ $text['open_workspace'] }}</button>
        <div class="flex flex-wrap justify-between gap-x-6 gap-y-2 text-sm">
            <a href="/forgot-password" class="link link-hover">{{ $text['forgot_password'] }}</a>
            @if (config('formaku.registration'))
                <a href="/register" class="link link-hover">{{ $text['create_customer_account'] }}</a>
            @endif
        </div>
    </form>
@endsection
