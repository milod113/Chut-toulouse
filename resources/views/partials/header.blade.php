<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__phone"><x-icon name="phone" :size="16" /> {{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></span>
        <ul class="topbar__links">
            @foreach (config('hopital.top_links') as $label => $url)
                <li><a href="{{ $url }}">{{ __($label) }}</a></li>
            @endforeach
            <li>@include('partials.language', ['class' => 'topbar__lang'])</li>
        </ul>
    </div>
</div>

<header class="site-header" data-header>
    <div class="container site-header__inner">
        @include('partials.logo')
        @include('partials.language', ['class' => 'lang-switch'])

        <nav class="main-nav" aria-label="{{ __('Menu principal') }}">
            <ul class="main-nav__list">
                @foreach (config('hopital.menu') as $section => $columns)
                    <li class="main-nav__item" data-dropdown>
                        <button type="button" class="main-nav__trigger" aria-expanded="false">
                            {{ __($section) }} <x-icon name="chevron" :size="16" />
                        </button>
                        <div class="mega">
                            <div class="container mega__inner">
                                <p class="mega__title">{{ __($section) }}</p>
                                @foreach ($columns as $heading => $links)
                                    <div class="mega__col">
                                        <p class="mega__heading">{{ __($heading) }}</p>
                                        <ul>
                                            @foreach ($links as $label => $url)
                                                <li><a href="{{ $url }}"><x-icon name="arrow-right" :size="16" /> {{ __($label) }}</a></li>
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
            <button type="button" class="btn-icon" data-open="search-panel" aria-label="{{ __('Rechercher') }}">
                <x-icon name="search" />
            </button>
            <a href="{{ route('pages.show', 'prendre-rendez-vous') }}" class="btn btn--primary">{{ __('Prendre RDV') }}</a>
        </div>
    </div>
</header>

{{-- Panneau de recherche (desktop + mobile) --}}
<div class="overlay-panel" id="search-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="{{ __('Fermer') }}"><x-icon name="close" /></button>
        <p class="overlay-panel__title">{{ __('Que recherchez-vous ?') }}</p>
        <x-search-form :action="route('search')" :placeholder="__('Un service, un médecin, un établissement...')" />
    </div>
</div>

{{-- Menu mobile (plein écran) --}}
<div class="overlay-panel overlay-panel--menu" id="menu-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="{{ __('Fermer') }}"><x-icon name="close" /></button>
        @include('partials.logo')
        <nav class="mobile-menu" aria-label="{{ __('Menu mobile') }}">
            @foreach (config('hopital.menu') as $section => $columns)
                <details class="mobile-menu__section">
                    <summary>{{ __($section) }} <x-icon name="chevron" :size="18" /></summary>
                    @foreach ($columns as $heading => $links)
                        <p class="mobile-menu__heading">{{ __($heading) }}</p>
                        <ul>
                            @foreach ($links as $label => $url)
                                <li><a href="{{ $url }}">{{ __($label) }}</a></li>
                            @endforeach
                        </ul>
                    @endforeach
                </details>
            @endforeach
            <ul class="mobile-menu__extra">
                @foreach (config('hopital.top_links') as $label => $url)
                    <li><a href="{{ $url }}">{{ __($label) }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>
</div>

{{-- En 1 clic --}}
<div class="overlay-panel overlay-panel--sheet" id="quick-panel" hidden>
    <div class="overlay-panel__box">
        <button type="button" class="overlay-panel__close" data-close aria-label="{{ __('Fermer') }}"><x-icon name="close" /></button>
        <p class="overlay-panel__title">{{ __('En 1 clic') }}</p>
        <ul class="quick-grid quick-grid--compact">
            @foreach ($quickLinks as $link)
                <li><a href="{{ $link->url }}" class="quick-link"><x-icon :name="$link->icon" :size="28" /><span>{{ __($link->label) }}</span></a></li>
            @endforeach
        </ul>
    </div>
</div>
