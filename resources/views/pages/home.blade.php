@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="hero__title">
            <span>{{ \App\Models\Setting::text('hero_line_1') }}</span>
            <strong>{{ \App\Models\Setting::text('hero_line_2') }}</strong>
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
            <h2 class="section__title">{{ __('En 1 clic') }}</h2>
        </div>
        <ul class="quick-grid">
            @foreach ($quickLinks as $link)
                <li><a href="{{ $link->url }}" class="quick-link"><x-icon :name="$link->icon" :size="32" /><span>{{ $link->translated('label') }}</span></a></li>
            @endforeach
        </ul>
    </div>
</section>

@if ($articles->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">{{ __('Actualités') }}</h2>
            <a href="{{ route('articles.index') }}" class="link-more">{{ __('Toutes les actualités') }} <x-icon name="arrow-right" :size="18" /></a>
        </div>
        <div class="news-grid">
            @foreach ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section section--dark">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">{{ __('Nos établissements') }}</h2>
            <a href="{{ route('establishments.index') }}" class="link-more">{{ __('Tous les établissements') }} <x-icon name="arrow-right" :size="18" /></a>
        </div>
        <div class="list-grid">
            @foreach ($establishments as $e)
                <x-list-card :href="route('establishments.show', $e)" :title="$e->localized('name')" :meta="$e->localized('address')" />
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">{{ __('Le CHU en chiffres') }}</h2>
            <a href="{{ route('about') }}" class="link-more">{{ __('Qui sommes-nous ?') }} <x-icon name="arrow-right" :size="18" /></a>
        </div>
        @include('partials.figures')
    </div>
</section>
@endsection
