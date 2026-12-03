<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · Administration</title>
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Readex+Pro:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=19">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=11">
    <script src="{{ asset('js/admin.js') }}?v=2" defer></script>
</head>
<body class="admin">
    <a class="skip-link" href="#contenu-admin">Aller au contenu</a>
    @auth
        <div class="admin-shell">
            @include('partials.admin-sidebar')
            <main class="admin-main" id="contenu-admin">
                @if (session('status'))
                    <p class="admin-status" role="status">{{ session('status') }}</p>
                @endif
                @yield('content')
            </main>
        </div>
    @else
        <main id="contenu-admin">
            @yield('content')
        </main>
    @endauth
</body>
</html>
