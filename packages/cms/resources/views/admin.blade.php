<!doctype html>
<html lang="pl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="formaku-prefix" content="/{{ trim(config('formaku.prefix'), '/') }}">
    @if (Route::has('logout'))
        <meta name="formaku-logout" content="{{ route('logout', absolute: false) }}">
    @endif
    <title>Formaku — Twój warsztat</title>
    <link rel="icon" href="/vendor/formaku/favicon.svg">
    <script>
        try {
            if (localStorage.getItem('formaku.admin.theme') === 'dark') document.documentElement.dataset.theme = 'dark';
        } catch {}
    </script>
    <link rel="stylesheet" href="/vendor/formaku/main.css">
</head>
<body class="formaku-panel">
    <div id="formaku"></div>
    <script type="module" src="/vendor/formaku/app.js"></script>
</body>
</html>
