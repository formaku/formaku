@extends('formaku::layout')

@section('content')
    <h1 class="mb-10 text-4xl font-semibold tracking-tight sm:text-5xl">Przestrzeń dla Twoich pomysłów.</h1>
    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($items as $item)
            <a href="/p/{{ $item->published_slug }}" class="panel-card p-8 hover:border-primary">
                <h2 class="text-2xl wrap-anywhere">{{ $item->published_title }}</h2>
                <p class="mt-4 text-primary">Zobacz więcej →</p>
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $items->links() }}</div>
@endsection
