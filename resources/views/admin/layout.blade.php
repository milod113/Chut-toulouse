<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Tableau de bord') · Administration · {{ config('hopital.name') }}</title>
    <link rel="icon" href="{{ asset(config('hopital.logo')) }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
</head>
<body class="admin">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
            <img src="{{ asset(config('hopital.logo')) }}" alt="" width="36" height="36">
            <span>{{ config('hopital.short_name') }}<small>Administration</small></span>
        </a>
        <nav class="sidebar__nav">
            <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])><x-icon name="grid" :size="20" /> Tableau de bord</a>
            <p class="sidebar__label">Contenu</p>
            @foreach (config('admin.resources') as $key => $res)
                <a href="{{ route('admin.resource.index', $key) }}" @class(['is-active' => request()->route('resource') === $key])><x-icon :name="$res['icon'] ?? 'arrow'" :size="20" /> {{ $res['label'] }}</a>
            @endforeach
            <p class="sidebar__label">Compte</p>
            <a href="{{ route('admin.profile') }}" @class(['is-active' => request()->routeIs('admin.profile')])><x-icon name="users" :size="20" /> Mon profil</a>
            <a href="{{ route('home') }}" target="_blank"><x-icon name="arrow" :size="20" /> Voir le site</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"><x-icon name="close" :size="20" /> Déconnexion</button>
            </form>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-top">
            <button type="button" class="admin-top__burger" onclick="document.body.classList.toggle('sidebar-open')" aria-label="Menu"><x-icon name="menu" /></button>
            <h1>@yield('heading', 'Tableau de bord')</h1>
            <div class="admin-top__actions">@yield('actions')</div>
        </header>

        <div class="admin-content">
            @if (session('status'))
                <div class="alert alert--success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error">Veuillez corriger les erreurs ci-dessous.</div>
            @endif
            @yield('content')
        </div>
    </div>
    <div class="sidebar-backdrop" onclick="document.body.classList.remove('sidebar-open')"></div>
</body>
</html>
