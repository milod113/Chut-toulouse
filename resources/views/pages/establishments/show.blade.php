@extends('layouts.app')
@section('title', $establishment->localized('name'))

@section('content')
<x-page-header :title="$establishment->localized('name')" :subtitle="$establishment->localized('address')" :breadcrumb="[__('Établissements') => route('establishments.index'), $establishment->localized('name') => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            <p>{{ $establishment->localized('description') }}</p>
            <h2>{{ __('Services présents sur ce site') }}</h2>
            <div class="list-grid list-grid--2">
                @foreach ($establishment->services as $s)
                    <x-list-card :href="route('services.show', $s)" :title="$s->localized('name')" :meta="$s->localized('category')" />
                @endforeach
            </div>
        </div>
        <aside class="info-box">
            <p class="info-box__title">{{ __('Accès') }}</p>
            <p><x-icon name="map" :size="20" /> {{ $establishment->localized('address') }}</p>
            <p><x-icon name="phone" :size="20" /> <bdi dir="ltr">{{ $establishment->phone }}</bdi></p>
            <a href="https://www.openstreetmap.org/search?query={{ urlencode($establishment->address) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">{{ __('Voir sur la carte') }}</a>
        </aside>
    </div>
</section>
@endsection
