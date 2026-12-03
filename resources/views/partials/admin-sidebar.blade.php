@php
    $user = auth()->user();

    if ($user->can('admin')) {
        // [titre du groupe => [[libellé, route, motif actif, icône, compteur]]]
        $groups = [
            '' => [['Tableau de bord', 'admin.dashboard', 'admin.dashboard', 'grid', null]],
            'À traiter' => [
                ['À valider', 'admin.changes.index', 'admin.changes.*', 'document', $pendingChanges],
                ['Messages', 'admin.messages.index', 'admin.messages.*', 'mail', $newMessages],
            ],
            'Publications' => [
                ['Annonces', 'admin.announcements.index', 'admin.announcements.*', 'heart', null],
                ['Actualités', 'admin.articles.index', 'admin.articles.*', 'calendar', null],
                ['Pages', 'admin.pages.index', 'admin.pages.*', 'document', null],
                ['Guides patients', 'admin.guides.index', 'admin.guides.*', 'heart', null],
            ],
            'Hôpital' => [
                ['Directions', 'admin.directions.index', 'admin.directions.*', 'map', null],
                ['Services', 'admin.services.index', 'admin.services.*', 'grid', null],
                ['Pôles', 'admin.poles.index', 'admin.poles.*', 'menu', null],
                ['Professionnels', 'admin.practitioners.index', 'admin.practitioners.*', 'users', null],
                ['Établissements', 'admin.establishments.index', 'admin.establishments.*', 'map', null],
            ],
            'Site' => [
                ['Accueil', 'admin.cards.index', ['admin.cards.*', 'admin.quick-links.*'], 'heart', null],
                ['Menu', 'admin.menu-items.index', 'admin.menu-items.*', 'menu', null],
                ['Plan d’accès', 'admin.map-points.index', 'admin.map-points.*', 'map', null],
                ['Valeurs', 'admin.core-values.index', 'admin.core-values.*', 'heart', null],
                ['Réglages', 'admin.settings.edit', 'admin.settings.*', 'document', null],
            ],
            'Accès' => [['Comptes', 'admin.users.index', 'admin.users.*', 'users', null]],
        ];
    } else {
        $groups = [
            '' => [
                ['Mon espace', 'admin.dashboard', $user->service_id ? 'admin.services.*' : 'admin.directions.*', 'grid', null],
                ['Mes demandes', 'admin.changes.index', 'admin.changes.*', 'document', null],
            ],
        ];
    }
@endphp
<aside class="admin-side" data-sidebar>
    <div class="admin-side__head">
        <a href="{{ route('admin.dashboard') }}" class="admin-side__brand">
            <img src="{{ asset(config('hopital.logo')) }}" alt="">
            <span><strong>Administration</strong>CHU de Tlemcen</span>
        </a>
        <button type="button" class="admin-side__toggle" aria-expanded="false" aria-controls="menu-admin" data-sidebar-toggle>
            <x-icon name="menu" :size="22" /> Menu
        </button>
    </div>

    <div class="admin-side__body" id="menu-admin">
        <nav aria-label="Administration">
            @foreach ($groups as $heading => $links)
                @if ($heading !== '')
                    <p class="admin-side__group">{{ $heading }}</p>
                @endif
                <ul>
                    @foreach ($links as [$label, $route, $active, $icon, $count])
                        <li>
                            <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($active)]) @if (request()->routeIs($active)) aria-current="page" @endif>
                                <x-icon :name="$icon" :size="19" />
                                <span>{{ $label }}</span>
                                @if ($count)<span class="admin-side__count">{{ $count }}</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="admin-side__foot">
            <p class="admin-side__user"><strong>{{ $user->name }}</strong>{{ $user->email }}</p>
            <ul>
                <li><a href="{{ route('admin.password.edit') }}" @class(['is-active' => request()->routeIs('admin.password.*')])><span>Mon mot de passe</span></a></li>
                <li><a href="{{ route('home') }}"><span>Voir le site</span></a></li>
            </ul>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn--accent btn--block">Déconnexion</button>
            </form>
        </div>
    </div>
</aside>
