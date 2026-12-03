<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · Administration</title>
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=4">
</head>
<body class="admin">
    @auth
        <header class="admin-bar">
            <div class="container admin-bar__inner">
                <a href="{{ route('admin.dashboard') }}" class="admin-bar__brand">Administration · {{ config('hopital.short_name') }}</a>
                <nav aria-label="Administration">
                    @foreach (['pages' => 'Pages', 'articles' => 'Actualités', 'services' => 'Services', 'practitioners' => 'Professionnels', 'establishments' => 'Établissements'] as $section => $label)
                        <a href="{{ route("admin.$section.index") }}" @class(['is-active' => request()->routeIs("admin.$section.*")])>{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('home') }}">Voir le site</a>
                </nav>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--accent">Déconnexion</button>
                </form>
            </div>
        </header>
    @endauth

    <main class="container admin-main">
        @if (session('status'))
            <p class="admin-status" role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
