<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · Administration</title>
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=7">
</head>
<body class="admin">
    @auth
        <header class="admin-bar">
            <div class="container admin-bar__inner">
                <a href="{{ route('admin.dashboard') }}" class="admin-bar__brand">Administration · {{ config('hopital.short_name') }}</a>
                <nav aria-label="Administration">
                    @can('admin')
                        @foreach (['pages' => 'Pages', 'articles' => 'Actualités', 'directions' => 'Directions', 'services' => 'Services', 'practitioners' => 'Professionnels', 'establishments' => 'Établissements'] as $section => $label)
                            <a href="{{ route("admin.$section.index") }}" @class(['is-active' => request()->routeIs("admin.$section.*")])>{{ $label }}</a>
                        @endforeach
                        <a href="{{ route('admin.messages.index') }}" @class(['is-active' => request()->routeIs('admin.messages.*')])>Messages ({{ $newMessages }})</a>
                        <a href="{{ route('admin.announcements.index') }}" @class(['is-active' => request()->routeIs('admin.announcements.*')])>Annonces</a>
                        <a href="{{ route('admin.changes.index') }}" @class(['is-active' => request()->routeIs('admin.changes.*')])>À valider ({{ $pendingChanges }})</a>
                        <a href="{{ route('admin.users.index') }}" @class(['is-active' => request()->routeIs('admin.users.*')])>Comptes</a>
                    @else
                        <a href="{{ route('admin.dashboard') }}">Mon espace</a>
                        <a href="{{ route('admin.changes.index') }}" @class(['is-active' => request()->routeIs('admin.changes.*')])>Mes demandes</a>
                    @endcan
                    <a href="{{ route('admin.password.edit') }}" @class(['is-active' => request()->routeIs('admin.password.*')])>Mon mot de passe</a>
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
