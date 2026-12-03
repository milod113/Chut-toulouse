@extends('layouts.app')
@section('title', $direction->localized('name'))

@php
    $members = $direction->members;
    $director = $members->firstWhere('id', $direction->director_id);
    $unassigned = $members->whereNull('direction_unit_id')->where('id', '!=', $director?->id);
    $missions = collect(preg_split('/\R/u', (string) $direction->localized('missions')))->map(fn (string $line): string => trim($line))->filter();
    $albums = $direction->photos->groupBy('album');
    $phone = $direction->phone ?: config('hopital.phone');
    $noticeGroups = collect(['tenders' => __('Appels d’offres'), 'competitions' => __('Concours et recrutement'), 'trainings' => __('Formations et stages'), 'events' => __('Agenda')])
        ->filter(fn (string $label, string $relation): bool => $direction->{$relation}->isNotEmpty());
    $sections = array_filter([
        'presentation' => __('Présentation'),
        'organisation' => $direction->units->isNotEmpty() ? __('Organisation') : null,
        'equipe' => $unassigned->isNotEmpty() ? __('Équipe') : null,
        'actualites' => $direction->news->isNotEmpty() ? __('Actualités') : null,
        'documents' => $direction->documents->isNotEmpty() ? __('Documents') : null,
        'galerie' => $albums->isNotEmpty() ? __('Galerie photos') : null,
    ]) + $noticeGroups->all();
@endphp

@section('content')
<div class="service">
    <header class="service-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __("Fil d'Ariane") }}">
                <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('directions.index') }}">{{ __('Nos directions') }}</a>
            </nav>
            <div @class(['service-hero__main', 'service-hero__main--chief' => $director])>
                <div>
                    <h1 dir="auto">{{ $direction->localized('name') }}</h1>
                    <div class="service-hero__actions">
                        <a href="{{ route('contact') }}" class="btn btn--accent">{{ __('Écrire un message') }}</a>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn service-hero__call"><x-icon name="phone" :size="18" /> <bdi dir="ltr">{{ $phone }}</bdi></a>
                    </div>
                </div>
                @if ($director)
                    <figure class="chief-card">
                        @if ($director->photo)
                            <img src="{{ asset('storage/'.$director->photo) }}" alt="{{ $director->full_name }}" width="260" height="260">
                        @else
                            <span class="chief-card__initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($director->first_name, 0, 1).mb_substr($director->last_name, 0, 1)) }}</span>
                        @endif
                        <figcaption>
                            <span class="chief-card__function">{{ __('Direction') }}</span>
                            <strong>{{ $director->full_name }}</strong>
                            @if ($role = $director->displayRole())
                                <span>{{ $role }}</span>
                            @endif
                        </figcaption>
                    </figure>
                @endif
            </div>
            <dl class="service-facts">
                <div>
                    <dt><x-icon name="map" :size="18" /> {{ __('Adresse') }}</dt>
                    <dd>{{ $direction->localized('location') ?: \App\Models\Setting::text('address') }}</dd>
                </div>
                @if ($direction->localized('reception_hours'))
                    <div>
                        <dt><x-icon name="calendar" :size="18" /> {{ __('Horaires de réception') }}</dt>
                        <dd>{{ $direction->localized('reception_hours') }}</dd>
                    </div>
                @endif
                @if ($direction->email)
                    <div>
                        <dt><x-icon name="mail" :size="18" /> {{ __('Adresse e-mail') }}</dt>
                        <dd><a href="mailto:{{ $direction->email }}">{{ $direction->email }}</a></dd>
                    </div>
                @endif
            </dl>
        </div>
    </header>

    @if (count($sections) > 1)
        <nav class="service-nav" aria-label="{{ __('Sur cette page') }}">
            <div class="container">
                @foreach ($sections as $anchor => $label)
                    <a href="#{{ $anchor }}">{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    @endif

    <section class="container service-block service-intro" id="presentation">
        <div>
            <h2>{{ __('Présentation') }}</h2>
            <p class="service-intro__lead" dir="auto">{{ $direction->localized('description') }}</p>
        </div>
        @if ($missions->isNotEmpty())
            <div class="service-missions">
                <h3>{{ __('Missions') }}</h3>
                <ul dir="auto">
                    @foreach ($missions as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    @if ($direction->units->isNotEmpty())
        <section class="container service-block" id="organisation">
            <div class="unit-board">
                <h2>{{ __('Organisation') }}</h2>
                @foreach ($direction->units as $unit)
                    @php($team = $members->where('direction_unit_id', $unit->id))
                    <article class="unit">
                        <h3 dir="auto">{{ $unit->localized('name') }}</h3>
                        <div class="unit__body">
                            @if ($unit->localized('description'))
                                <p dir="auto">{{ $unit->localized('description') }}</p>
                            @endif
                            @if ($unit->head?->is_visible)
                                <p class="unit__line">{{ __('Responsable') }} : <strong>{{ $unit->head->full_name }}</strong></p>
                            @endif
                            @if ($unit->phone)
                                <p class="unit__line">{{ __('Téléphone') }} : <bdi dir="ltr">{{ $unit->phone }}</bdi></p>
                            @endif
                            @if ($team->isNotEmpty())
                                <details class="unit__team">
                                    <summary>{{ __('Équipe') }} ({{ $team->count() }})</summary>
                                    <ul class="staff">
                                        @foreach ($team as $person)
                                            @include('partials.person', ['person' => $person])
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($unassigned->isNotEmpty())
        <section class="container service-block service-row" id="equipe">
            <h2>{{ __('Équipe') }}</h2>
            <ul class="staff">
                @foreach ($unassigned as $person)
                    @include('partials.person', ['person' => $person])
                @endforeach
            </ul>
        </section>
    @endif

    @if ($direction->news->isNotEmpty())
        <section class="container service-block" id="actualites">
            <h2 class="service-heading">{{ __('Actualités') }}</h2>
            <div class="news-grid">
                @foreach ($direction->news as $article)
                    @include('partials.article-card', ['article' => $article])
                @endforeach
            </div>
        </section>
    @endif

    @if ($direction->documents->isNotEmpty())
        <section class="container service-block service-row" id="documents">
            <h2>{{ __('Documents') }}</h2>
            <ul class="timeline">
                @foreach ($direction->documents as $document)
                    <li>
                        <span class="timeline__year">{{ $document->year }}</span>
                        <div>
                            <h3 dir="auto">{{ $document->localized('title') }}</h3>
                            <p class="timeline__meta">{{ __($document->type) }}</p>
                            @if ($document->localized('description'))
                                <p dir="auto">{{ $document->localized('description') }}</p>
                            @endif
                            @if ($document->file)
                                <a href="{{ asset('storage/'.$document->file) }}" target="_blank" rel="noopener">{{ __('Télécharger le PDF') }}</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($albums->isNotEmpty())
        <section class="container service-block" id="galerie">
            <h2 class="service-heading">{{ __('Galerie photos') }}</h2>
            @foreach ($albums as $photos)
                <h3 class="album__title" dir="auto">{{ $photos->first()->localized('album') }}@if ($photos->first()->taken_on) <small>{{ $photos->first()->taken_on->translatedFormat('d F Y') }}</small>@endif</h3>
                <ul class="gallery">
                    @foreach ($photos as $photo)
                        <li>
                            <figure>
                                <a href="{{ asset('storage/'.$photo->image) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/'.$photo->image) }}" alt="{{ $photo->localized('caption') ?: $photo->localized('album') }}" loading="lazy">
                                </a>
                                @if ($photo->localized('caption'))
                                    <figcaption dir="auto">{{ $photo->localized('caption') }}</figcaption>
                                @endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </section>
    @endif

    @foreach ($noticeGroups as $relation => $label)
        <section class="container service-block service-row notices" id="{{ $relation }}">
            <h2>{{ $label }}</h2>
            <ul>
                @foreach ($direction->{$relation}->sortByDesc(fn ($notice) => $notice->isActive()) as $notice)
                    @include('partials.notice', ['notice' => $notice])
                @endforeach
            </ul>
        </section>
    @endforeach

    <div class="service-end"></div>
</div>
@endsection
