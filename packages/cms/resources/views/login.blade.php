@extends('formaku::layout', ['title' => 'Zaloguj się'])

@section('content')
    <form method="post" action="/login" class="portal auth-card panel-card">
        @csrf
        <h1 class="text-2xl font-semibold tracking-tight">Zaloguj się</h1>
        @if ($errors->any())
            <p role="alert" class="text-error">{{ $errors->first() }}</p>
        @endif
        <label>
            <span class="field-label">E-mail</span>
            <input class="input w-full" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required>
        </label>
        <label>
            <span class="field-label">Hasło</span>
            <input class="input w-full" name="password" type="password" autocomplete="current-password" required>
        </label>
        <button class="btn btn-primary w-full">Otwórz swoją przestrzeń</button>
        <div class="flex flex-wrap justify-between gap-x-6 gap-y-2 text-sm">
            <a href="/forgot-password" class="link link-hover">Nie pamiętam hasła</a>
            @if (config('formaku.registration'))
                <a href="/register" class="link link-hover">Utwórz konto klienta</a>
            @endif
        </div>
    </form>
@endsection
