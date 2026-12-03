@extends('layouts.app')
@section('title', __('Plan d’accès'))

@php
    $groups = $points->groupBy('kind');
    $latitude = config('hopital.map_latitude');
    $longitude = config('hopital.map_longitude');
    $hasPosition = $latitude !== null && $longitude !== null;
    $destination = $hasPosition ? "{$latitude},{$longitude}" : \App\Models\Setting::text('address');
@endphp

@section('content')
<x-page-header :title="__('Plan d’accès')" :subtitle="__('Pour vous repérer sur le site du CHU et venir jusqu’à nous.')" :breadcrumb="[__('Plan d’accès') => null]" />

<div class="container access">
    @if (config('hopital.site_plan'))
        <figure class="site-plan">
            @include('partials.site-plan', ['points' => $points])
            @if ($points->isNotEmpty())
                <figcaption>{{ __('Les numéros renvoient à la liste ci-dessous.') }}</figcaption>
            @endif
        </figure>
    @else
        <p class="access__empty">{{ __('Le plan détaillé du site sera publié prochainement.') }}</p>
    @endif

    <div class="access__body">
        <div class="access__legend">
            @foreach (\App\Models\MapPoint::KINDS as $kind => $label)
                @continue(! $groups->has($kind))
                <section class="legend legend--{{ $kind }}">
                    <h2>{{ __($label) }}</h2>
                    <ol>
                        @foreach ($groups[$kind] as $point)
                            <li id="repere-{{ $point->number }}">
                                <span class="legend__number" aria-hidden="true">{{ $point->number }}</span>
                                <span>
                                    <strong dir="auto">{{ $point->localized('name') }}</strong>
                                    @if ($point->localized('description'))
                                        <span dir="auto">{{ $point->localized('description') }}</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endforeach
            @unless ($groups->has('emergency'))
                <p class="access__urgent"><a href="{{ route('pages.show', 'urgences') }}">{{ __('Voir les numéros d’urgence') }}</a></p>
            @endunless
        </div>

        <aside class="info-box access__come">
            <p class="info-box__title">{{ __('Venir au CHU') }}</p>
            <p><x-icon name="map" :size="20" /> {{ \App\Models\Setting::text('address') }}</p>
            <p><x-icon name="phone" :size="20" /> <span>{{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></span></p>
            @if ($hasPosition)
                <iframe class="access__map" title="{{ __('Carte de la ville autour du CHU') }}" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox={{ $longitude - 0.006 }}%2C{{ $latitude - 0.004 }}%2C{{ $longitude + 0.006 }}%2C{{ $latitude + 0.004 }}&amp;layer=mapnik&amp;marker={{ $latitude }}%2C{{ $longitude }}"></iframe>
            @endif
            <a href="https://www.google.com/maps/dir/?api=1&amp;destination={{ urlencode($destination) }}" class="btn btn--accent btn--block" target="_blank" rel="noopener">{{ __('Calculer mon itinéraire') }}</a>
        </aside>
    </div>
</div>
@endsection
