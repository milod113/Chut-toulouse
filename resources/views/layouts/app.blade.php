<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ config('hopital.name') }}</title>
    <meta name="description" content="@yield('description', config('hopital.name') . ' – ' . config('hopital.baseline'))">
    <meta name="theme-color" content="#00506E">
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    @include('partials.header')

    <main id="contenu">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-bar')

    <script src="{{ asset('js/app.js') }}?v=1" defer></script>
</body>
</html>
