<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__phone"><x-icon name="phone" :size="16" /> {{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></span>
        <ul class="topbar__links">
            @foreach ($topLinks as $link)
                <li><a href="{{ $link->url }}">{{ $link->translated('label') }}</a></li>
            @endforeach
            <li>@include('partials.contrast', ['class' => 'topbar__contrast'])</li>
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
                @foreach ($mainMenu as $section)
                    <li class="main-nav__item" data-dropdown>
                        <button type="button" class="main-nav__trigger" aria-expanded="false">
                            {{ $section->translated('label') }} <x-icon name="chevron" :size="16" />
                        </button>
                        <div class="mega">
                            <div class="container mega__inner">
                                <p class="mega__title">{{ $section->translated('label') }}</p>
                                @foreach ($section->children as $column)
                                    <div class="mega__col">
                                        <p class="mega__heading">{{ $column->translated('label') }}</p>
                                        <ul>
                                            @foreach ($column->children as $link)
                                                <li><a href="{{ $link->url }}"><x-icon name="arrow-right" :size="16" /> {{ $link->translated('label') }}</a></li>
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
            @foreach ($mainMenu as $section)
                <details class="mobile-menu__section">
                    <summary>{{ $section->translated('label') }} <x-icon name="chevron" :size="18" /></summary>
                    @foreach ($section->children as $column)
                        <p class="mobile-menu__heading">{{ $column->translated('label') }}</p>
                        <ul>
                            @foreach ($column->children as $link)
                                <li><a href="{{ $link->url }}">{{ $link->translated('label') }}</a></li>
                            @endforeach
                        </ul>
                    @endforeach
                </details>
            @endforeach
            @include('partials.contrast', ['class' => 'mobile-menu__contrast'])
            <ul class="mobile-menu__extra">
                @foreach ($topLinks as $link)
                    <li><a href="{{ $link->url }}">{{ $link->translated('label') }}</a></li>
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
                <li><a href="{{ $link->url }}" class="quick-link"><x-icon :name="$link->icon" :size="28" /><span>{{ $link->translated('label') }}</span></a></li>
            @endforeach
        </ul>
    </div>
</div>
