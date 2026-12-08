@extends('layouts.app')

@php
    // Couleurs de « lignes » de signalétique, attribuées aux destinations dans l'ordre
    $lines = ['sarcelle', 'vert', 'ambre', 'ciel'];
    $lead = $articles->first();
    $others = $articles->slice(1);
@endphp

@section('content')
{{-- Accueil : le panneau d'orientation --------------------------------- --}}
<section class="orient" aria-labelledby="orient-title">
    <div class="container orient__grid">
        <div class="orient__intro">
            <h1 class="orient__title" id="orient-title">Où <span class="nowrap">allez-vous&nbsp;?</span></h1>
            <p class="orient__lead">Trouvez un service, un médecin ou l’un de nos sites, ou allez directement à votre démarche.</p>

            <form action="{{ route('search') }}" method="get" class="orient__search" role="search">
                <label for="orient-q" class="visually-hidden">Rechercher un service, un médecin ou un site</label>
                <input id="orient-q" type="search" name="q" placeholder="Cardiologie, Dr Martin, maternité…" autocomplete="off">
                <button type="submit"><x-icon name="search" :size="22" /><span>Rechercher</span></button>
            </form>

            <aside class="urgence" aria-label="Urgences">
                <p class="urgence__call">
                    <span class="urgence__num">15</span>
                    <span>En cas d’urgence vitale, appelez le SAMU. Depuis un portable, le 112 fonctionne aussi.</span>
                </p>
                <a href="{{ route('placeholder') }}" class="urgence__link">Où sont les urgences ?</a>
            </aside>
        </div>

        <nav class="board" aria-label="Accès directs">
            <ul class="board__list">
                @foreach ($cards as $card)
                    <li>
                        <a href="{{ $card->url }}" class="board__row board__row--{{ $lines[$loop->index % count($lines)] }}">
                            <span class="board__label">{{ $card->title }}</span>
                            <x-icon name="arrow-right" class="board__arrow" :size="28" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</section>

{{-- Démarches courantes -------------------------------------------------- --}}
<section class="home-band" aria-labelledby="demarches-title">
    <div class="container home-band__grid">
        <h2 class="home-h2" id="demarches-title">Vos démarches</h2>
        <ul class="tasks">
            @foreach ($quickLinks as $link)
                <li>
                    <a href="{{ $link->url }}" class="tasks__link">
                        <x-icon :name="$link->icon" :size="24" />
                        <span>{{ $link->label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Actualités ------------------------------------------------------------ --}}
@if ($lead)
<section class="home-band home-band--news" aria-labelledby="news-title">
    <div class="container">
        <div class="home-head">
            <h2 class="home-h2" id="news-title">Actualités</h2>
            <a href="{{ route('articles.index') }}" class="home-more">Toutes les actualités</a>
        </div>

        <div class="news">
            <a href="{{ route('articles.show', $lead) }}" class="news__lead">
                <img src="{{ asset($lead->image ?? 'images/news-1.svg') }}" alt="" loading="lazy">
                <span class="news__body">
                    <span class="news__meta">
                        <span>{{ $lead->category }}</span>
                        <time datetime="{{ $lead->published_at?->toDateString() }}">{{ $lead->published_at?->translatedFormat('j F Y') }}</time>
                    </span>
                    <span class="news__title news__title--lead">{{ $lead->title }}</span>
                    @if ($lead->excerpt)<span class="news__excerpt">{{ $lead->excerpt }}</span>@endif
                </span>
            </a>

            <ul class="news__list">
                @foreach ($others as $article)
                    <li>
                        <a href="{{ route('articles.show', $article) }}" class="news__item">
                            <span class="news__meta">
                                <span>{{ $article->category }}</span>
                                <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('j F Y') }}</time>
                            </span>
                            <span class="news__title">{{ $article->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endif

{{-- Établissements -------------------------------------------------------- --}}
<section class="home-band home-band--sites" aria-labelledby="sites-title">
    <div class="container">
        <div class="home-head">
            <h2 class="home-h2" id="sites-title">Nos établissements</h2>
            <a href="{{ route('establishments.index') }}" class="home-more">Tous les établissements</a>
        </div>
        <ul class="sites">
            @foreach ($establishments as $e)
                <li>
                    <a href="{{ route('establishments.show', $e) }}" class="sites__item">
                        <span class="sites__name">{{ $e->name }}</span>
                        <span class="sites__addr"><x-icon name="map" :size="18" /> {{ $e->address }}</span>
                        @if ($e->phone)<span class="sites__phone">{{ $e->phone }}</span>@endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Don ------------------------------------------------------------------- --}}
<section class="home-band" aria-labelledby="don-title">
    <div class="container don">
        <div>
            <h2 class="home-h2" id="don-title">Soutenir l’hôpital</h2>
            <p>Les dons financent des projets de recherche, du matériel et des espaces plus confortables pour les patients et leurs proches.</p>
        </div>
        <a href="{{ route('placeholder') }}" class="btn btn--primary">Faire un don</a>
    </div>
</section>
@endsection
