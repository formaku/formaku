@extends('formaku::layout', ['title' => 'Potwierdź adres e-mail'])

@section('content')
    <div class="portal auth-card panel-card">
        <h1 class="text-2xl font-semibold tracking-tight">Potwierdź adres e-mail</h1>
        <p>Otwórz odnośnik w wiadomości, aby aktywować konto.</p>
        @if (session('status'))
            <p role="status" class="text-success">{{ session('status') }}</p>
        @endif
        <div class="flex flex-wrap gap-2">
            <form method="post" action="/email/verification-notification">
                @csrf
                <button class="btn btn-primary">Wyślij wiadomość ponownie</button>
            </form>
            @include('formaku::logout')
        </div>
    </div>
@endsection
