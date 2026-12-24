@extends('formaku::layout', ['title' => 'Utwórz konto'])

@section('content')
    <form method="post" class="portal auth-card panel-card">
        @csrf
        <h1 class="text-2xl font-semibold tracking-tight">Utwórz konto</h1>
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">Imię</span>
            <input class="input w-full" name="name" autocomplete="name" value="{{ old('name') }}" required>
        </label>
        <label>
            <span class="field-label">E-mail</span>
            <input class="input w-full" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
        </label>
        <div>
            <label for="register-password" class="field-label">Hasło</label>
            <input id="register-password" class="input w-full" name="password" type="password" autocomplete="new-password"
                minlength="12" aria-describedby="register-password-hint" required>
            <p id="register-password-hint" class="mt-1 text-sm text-base-content/70">Co najmniej 12 znaków.</p>
        </div>
        <label>
            <span class="field-label">Powtórz hasło</span>
            <input class="input w-full" name="password_confirmation" type="password" autocomplete="new-password" required>
        </label>
        <button class="btn btn-primary w-full">Utwórz konto</button>
        <a href="/login" class="link link-hover text-sm">Mam już konto</a>
    </form>
@endsection
