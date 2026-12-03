<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ \App\Models\Setting::text('name') }}</title>
    <meta name="description" content="@yield('description', \App\Models\Setting::text('name') . ' – ' . \App\Models\Setting::text('baseline'))">
    <meta name="theme-color" content="#1D4E7C">
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ app()->isLocale('ar') ? 'Readex+Pro' : 'Lexend' }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=23">
    {{-- Appliqué avant l’affichage, pour éviter un clignotement. --}}
    <script>try { if (localStorage.getItem('contraste') === 'eleve') { document.documentElement.classList.add('contrast'); } } catch (error) {}</script>
</head>
<body>
    <a class="skip-link" href="#contenu">{{ __('Aller au contenu') }}</a>

    @include('partials.announcements')
    @include('partials.header')

    <main id="contenu">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-bar')

    <script src="{{ asset('js/app.js') }}?v=2" defer></script>
</body>
</html>
