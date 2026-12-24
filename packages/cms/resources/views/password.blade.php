@extends('formaku::layout', ['title' => 'Ustaw nowe hasło'])

@section('content')
    <form method="post" action="{{ $reset ? '/reset-password' : '/forgot-password' }}" class="portal auth-card panel-card">
        @csrf
        <h1 class="text-2xl font-semibold tracking-tight">Ustaw nowe hasło</h1>
        @if (session('status'))
            <p role="status" class="text-success">{{ session('status') }}</p>
        @elseif (! $reset)
            <p class="text-base-content/70">Podaj adres e-mail konta. Wyślemy na niego odnośnik do zmiany hasła.</p>
        @endif
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">E-mail</span>
            <input class="input w-full" name="email" type="email" autocomplete="username" value="{{ old('email', request('email')) }}" required>
        </label>
        @if ($reset)
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="new-password" class="field-label">Nowe hasło</label>
                <input id="new-password" class="input w-full" name="password" type="password" autocomplete="new-password"
                    minlength="12" aria-describedby="new-password-hint" required>
                <p id="new-password-hint" class="mt-1 text-sm text-base-content/70">Co najmniej 12 znaków.</p>
            </div>
            <label>
                <span class="field-label">Powtórz hasło</span>
                <input class="input w-full" name="password_confirmation" type="password" autocomplete="new-password" required>
            </label>
        @endif
        <button class="btn btn-primary w-full">{{ $reset ? 'Zmień hasło' : 'Wyślij instrukcję' }}</button>
        <a href="/login" class="link link-hover text-sm">Wróć do logowania</a>
    </form>
@endsection
