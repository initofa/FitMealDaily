<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('fitmeal.nama') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fitmeal.css') }}?v=21">
</head>
<body>
    <div class="auth">
        <div class="box">
            <a href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ config('fitmeal.nama') }}" class="logo-big"></a>
            <p class="tagline">Eat healthy, live better.</p>
            <div class="panel">{{ $slot }}</div>
        </div>
    </div>
</body>
</html>
