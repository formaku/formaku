@extends('formaku::layout', ['title' => $text['confirm_email']])

@section('content')
    <div class="portal auth-card panel-card">
        @include('formaku::account-heading', ['heading' => $text['confirm_email']])
        <p>{{ $text['confirm_email_intro'] }}</p>
        @if (session('status'))
            <p role="status" class="text-success">{{ session('status') }}</p>
        @endif
        <div class="flex flex-wrap gap-2">
            <form method="post" action="/email/verification-notification">
                @csrf
                <button class="btn btn-primary">{{ $text['send_again'] }}</button>
            </form>
            @include('formaku::logout')
        </div>
    </div>
@endsection
