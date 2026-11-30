@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="hero__title">
            <span>{{ config('hopital.hero_line_1') }}</span>
            <strong>{{ config('hopital.hero_line_2') }}</strong>
        </h1>

        <div class="home-cards">
            @foreach ($cards as $card)
                <x-home-card :card="$card" />
            @endforeach
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">En 1 clic</h2>
        </div>
        <ul class="quick-grid">
            @foreach ($quickLinks as $link)
                <li><a href="{{ $link->url }}" class="quick-link"><x-icon :name="$link->icon" :size="32" /><span>{{ $link->label }}</span></a></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">Actualités</h2>
            <a href="{{ route('articles.index') }}" class="link-more">Toutes les actualités <x-icon name="arrow-right" :size="18" /></a>
        </div>
        <div class="news-grid">
            @foreach ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @endforeach
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">Nos établissements</h2>
            <a href="{{ route('establishments.index') }}" class="link-more">Tous les établissements <x-icon name="arrow-right" :size="18" /></a>
        </div>
        <div class="list-grid">
            @foreach ($establishments as $e)
                <x-list-card :href="route('establishments.show', $e)" :title="$e->name" :meta="$e->address" />
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="banner">
            <div>
                <h2 class="banner__title">Soutenez l’hôpital</h2>
                <p>Vos dons financent la recherche, l’innovation et le confort des patients.</p>
            </div>
            <a href="{{ route('placeholder') }}" class="btn btn--accent">Faire un don</a>
        </div>
    </div>
</section>
@endsection
