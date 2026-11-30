<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__phone"><x-icon name="phone" :size="16" /> Standard : {{ config('hopital.phone') }}</span>
        <ul class="topbar__links">
            @foreach (config('hopital.top_links') as $label => $url)
                <li><a href="{{ $url }}">{{ $label }}</a></li>
            @endforeach
        </ul>
    </div>
</div>

<header class="site-header" data-header>
    <div class="container site-header__inner">
        @include('partials.logo')

        <nav class="main-nav" aria-label="Menu principal">
            <ul class="main-nav__list">
                @foreach (config('hopital.menu') as $section => $columns)
                    <li class="main-nav__item" data-dropdown>
                        <button type="button" class="main-nav__trigger" aria-expanded="false">
                            {{ $section }} <x-icon name="chevron" :size="16" />
                        </button>
                        <div class="mega">
                            <div class="container mega__inner">
                                <p class="mega__title">{{ $section }}</p>
                                @foreach ($columns as $heading => $links)
                                    <div class="mega__col">
                                        <p class="mega__heading">{{ $heading }}</p>
                                        <ul>
                                            @foreach ($links as $label => $url)
                                                <li><a href="{{ $url }}"><x-icon name="arrow-right" :size="16" /> {{ $label }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="site-header__actions">
            <button type="button" class="btn-icon" data-open="search-panel" aria-label="Rechercher">
                <x-icon name="search" />
            </button>
            <a href="{{ route('placeholder') }}" class="btn btn--primary">Prendre RDV</a>
        </div>
    </div>
</header>

{{-- Panneau de recherche (desktop + mobile) --}}
<div class="overlay-panel" id="search-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="Fermer"><x-icon name="close" /></button>
        <p class="overlay-panel__title">Que recherchez-vous ?</p>
        <x-search-form :action="route('search')" placeholder="Un service, un médecin, un établissement..." />
    </div>
</div>

{{-- Menu mobile (plein écran) --}}
<div class="overlay-panel overlay-panel--menu" id="menu-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="Fermer"><x-icon name="close" /></button>
        @include('partials.logo')
        <nav class="mobile-menu" aria-label="Menu mobile">
            @foreach (config('hopital.menu') as $section => $columns)
                <details class="mobile-menu__section">
                    <summary>{{ $section }} <x-icon name="chevron" :size="18" /></summary>
                    @foreach ($columns as $heading => $links)
                        <p class="mobile-menu__heading">{{ $heading }}</p>
                        <ul>
                            @foreach ($links as $label => $url)
                                <li><a href="{{ $url }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    @endforeach
                </details>
            @endforeach
            <ul class="mobile-menu__extra">
                @foreach (config('hopital.top_links') as $label => $url)
                    <li><a href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>
</div>

{{-- En 1 clic --}}
<div class="overlay-panel overlay-panel--sheet" id="quick-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="Fermer"><x-icon name="close" /></button>
        <p class="overlay-panel__title">En 1 clic</p>
        <ul class="quick-grid quick-grid--compact">
            @foreach ($quickLinks as $link)
                <li><a href="{{ $link->url }}" class="quick-link"><x-icon :name="$link->icon" :size="28" /><span>{{ $link->label }}</span></a></li>
            @endforeach
        </ul>
    </div>
</div>
