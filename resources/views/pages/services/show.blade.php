@extends('layouts.app')
@section('title', $service->localized('name'))

@php
    $staff = $service->practitioners;
    $chief = $staff->firstWhere('id', $service->chief_id);
    $unassigned = $staff->whereNull('unit_id')->where('id', '!=', $chief?->id);
    $missions = collect(preg_split('/\R/u', (string) $service->localized('missions')))->map(fn (string $line): string => trim($line))->filter();
    $actGroups = $service->acts->groupBy(fn ($act) => $act->unit_id ?? 0)
        ->sortBy(fn ($acts, $unitId) => $service->units->search(fn ($unit) => $unit->id === $unitId) === false ? PHP_INT_MAX : $service->units->search(fn ($unit) => $unit->id === $unitId));
    $phone = $service->phone ?: config('hopital.phone');
    $address = $service->localized('location') ?: $service->establishment?->localized('address');
    $sections = array_filter([
        'presentation' => __('Présentation'),
        'unites' => $service->units->isNotEmpty() ? __('Unités') : null,
        'actes' => $service->acts->isNotEmpty() ? __('Actes') : null,
        'equipe' => $unassigned->isNotEmpty() ? __('Équipe du service') : null,
        'travaux' => $service->works->isNotEmpty() ? __('Travaux') : null,
        'publications' => $service->publications->isNotEmpty() ? __('Publications') : null,
        'galerie' => $service->photos->isNotEmpty() ? __('Galerie photos') : null,
        'guides' => $service->guides->isNotEmpty() ? __('Guides pour les patients') : null,
    ]);
@endphp

@section('content')
<div class="service">
    <header @class(['service-hero', 'service-hero--photo' => $service->banner]) @if ($service->banner) style="--banner: url('{{ $service->bannerUrl() }}')" @endif>
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __("Fil d'Ariane") }}">
                <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('services.index') }}">{{ __('Services') }}</a>
            </nav>
            <div @class(['service-hero__main', 'service-hero__main--chief' => $chief])>
                <div>
                    <h1 dir="auto">{{ $service->localized('name') }}</h1>
                    @if ($service->localized('category'))
                        <p class="service-hero__category">{{ $service->localized('category') }}</p>
                    @endif
                    <div class="service-hero__actions">
                        <a href="{{ route('pages.show', 'prendre-rendez-vous') }}" class="btn btn--accent">{{ __('Prendre rendez-vous') }}</a>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn service-hero__call"><x-icon name="phone" :size="18" /> <bdi dir="ltr">{{ $phone }}</bdi></a>
                    </div>
                </div>
                @if ($chief)
                    <figure class="chief-card">
                        @if ($chief->photo)
                            <img src="{{ asset('storage/'.$chief->photo) }}" alt="{{ $chief->full_name }}" width="260" height="260">
                        @else
                            <span class="chief-card__initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($chief->first_name, 0, 1).mb_substr($chief->last_name, 0, 1)) }}</span>
                        @endif
                        <figcaption>
                            <span class="chief-card__function">{{ __('Chef de service') }}</span>
                            <strong>{{ $chief->full_name }}</strong>
                            @if ($role = $chief->displayRole())
                                <span>{{ $role }}</span>
                            @endif
                        </figcaption>
                    </figure>
                @endif
            </div>
            <dl class="service-facts">
                @if ($service->establishment || $address)
                    <div>
                        <dt><x-icon name="map" :size="18" /> {{ __('Adresse') }}</dt>
                        <dd>
                            @if ($service->establishment)
                                <a href="{{ route('establishments.show', $service->establishment) }}">{{ $service->establishment->localized('name') }}</a><br>
                            @endif
                            {{ $address }}
                        </dd>
                    </div>
                @endif
                @if ($service->localized('consultation_hours'))
                    <div>
                        <dt><x-icon name="calendar" :size="18" /> {{ __('Consultations') }}</dt>
                        <dd>{{ $service->localized('consultation_hours') }}</dd>
                    </div>
                @endif
                @if ($service->email)
                    <div>
                        <dt><x-icon name="mail" :size="18" /> {{ __('Adresse e-mail') }}</dt>
                        <dd><a href="mailto:{{ $service->email }}">{{ $service->email }}</a></dd>
                    </div>
                @endif
                @if ($service->beds)
                    <div>
                        <dt><x-icon name="users" :size="18" /> {{ __('Nombre de lits') }}</dt>
                        <dd>{{ $service->beds }}</dd>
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
            <p class="service-intro__lead" dir="auto">{{ $service->localized('description') }}</p>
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

    @if ($service->units->isNotEmpty())
        <section class="container service-block" id="unites">
            <div class="unit-board">
                <h2>{{ __('Unités') }}</h2>
                @foreach ($service->units as $unit)
                    @php($members = $staff->where('unit_id', $unit->id))
                    <article class="unit">
                        <h3 dir="auto">{{ $unit->localized('name') }}</h3>
                        <div class="unit__body">
                            @if ($unit->localized('description'))
                                <p dir="auto">{{ $unit->localized('description') }}</p>
                            @endif
                            @if ($unit->chief?->is_visible)
                                <p class="unit__line">{{ __('Chef d’unité') }} : <strong>{{ $unit->chief->full_name }}</strong></p>
                            @endif
                            @if ($unit->phone)
                                <p class="unit__line">{{ __('Téléphone') }} : <bdi dir="ltr">{{ $unit->phone }}</bdi></p>
                            @endif
                            @if ($members->isNotEmpty())
                                <details class="unit__team">
                                    <summary>{{ __('Équipe de l’unité') }} ({{ $members->count() }})</summary>
                                    @include('partials.staff', ['people' => $members])
                                </details>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($service->acts->isNotEmpty())
        <section class="container service-block service-row" id="actes">
            <h2>{{ __('Actes') }}</h2>
            <div>
                @foreach ($actGroups as $acts)
                    <div class="act-group">
                        @if ($acts->first()->unit)
                            <h3 dir="auto">{{ $acts->first()->unit->localized('name') }}</h3>
                        @endif
                        <ul>
                            @foreach ($acts as $act)
                                <li>
                                    <h4 dir="auto">{{ $act->localized('name') }}</h4>
                                    @if ($act->localized('description'))
                                        <p dir="auto">{{ $act->localized('description') }}</p>
                                    @endif
                                    @if ($act->localized('preparation'))
                                        <details>
                                            <summary>{{ __('Préparation du patient') }}</summary>
                                            <p dir="auto">{{ $act->localized('preparation') }}</p>
                                        </details>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($unassigned->isNotEmpty())
        <section class="container service-block service-row" id="equipe">
            <h2>{{ __('Équipe du service') }}</h2>
            <div>@include('partials.staff', ['people' => $unassigned])</div>
        </section>
    @endif

    @if ($service->works->isNotEmpty())
        <section class="container service-block service-row" id="travaux">
            <h2>{{ __('Travaux') }}</h2>
            <ul class="timeline">
                @foreach ($service->works as $work)
                    <li>
                        <span class="timeline__year">{{ $work->year }}</span>
                        <div>
                            <h3 dir="auto">{{ $work->localized('title') }}</h3>
                            <p class="timeline__meta">{{ collect([__($work->type), __($work->status)])->implode(app()->isLocale('ar') ? '، ' : ', ') }}</p>
                            @if ($work->localized('description'))
                                <p dir="auto">{{ $work->localized('description') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($service->publications->isNotEmpty())
        <section class="container service-block service-row" id="publications">
            <h2>{{ __('Publications') }}</h2>
            <ul class="timeline">
                @foreach ($service->publications as $publication)
                    <li>
                        <span class="timeline__year">{{ $publication->year }}</span>
                        <div dir="auto">
                            <h3>{{ $publication->title }}</h3>
                            <p>{{ $publication->authors }}</p>
                            @if ($publication->journal)
                                <p class="timeline__meta">{{ $publication->journal }}</p>
                            @endif
                            @if ($publication->url)
                                <a href="{{ $publication->url }}" rel="noopener" target="_blank">{{ __('Consulter la publication') }}</a>
                            @endif
                            @if ($publication->pdf)
                                <a href="{{ asset('storage/'.$publication->pdf) }}" target="_blank" rel="noopener">{{ __('Télécharger le PDF') }}</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($service->photos->isNotEmpty())
        <section class="container service-block" id="galerie">
            <h2 class="service-heading">{{ __('Galerie photos') }}</h2>
            @include('partials.gallery', ['photos' => $service->photos])
        </section>
    @endif

    @if ($service->guides->isNotEmpty())
        <section class="container service-block" id="guides">
            <h2 class="service-heading">{{ __('Guides pour les patients') }}</h2>
            @include('partials.guide-list', ['guides' => $service->guides])
        </section>
    @endif

    <aside class="container service-urgent">
        <p>{{ __('En cas de danger vital, n’attendez pas un rendez-vous.') }}</p>
        <a href="{{ route('pages.show', 'urgences') }}">{{ __('Voir les numéros d’urgence') }}</a>
    </aside>
</div>
@endsection
