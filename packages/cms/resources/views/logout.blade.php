@if (Auth::check() && Route::has('logout'))
    <form method="post" action="{{ route('logout', absolute: false) }}">
        @csrf
        <button type="submit" class="btn">{{ $text['log_out'] ?? 'Wyloguj się' }}</button>
    </form>
@endif
