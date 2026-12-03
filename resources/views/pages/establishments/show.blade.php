@extends('layouts.app')
@section('title', $establishment->localized('name'))

@section('content')
<x-page-header :title="$establishment->localized('name')" :subtitle="$establishment->localized('address')" :breadcrumb="[__('Établissements') => route('establishments.index'), $establishment->localized('name') => null]" />

@if ($establishment->banner)
    <div class="container place-banner">
        <img src="{{ $establishment->bannerUrl() }}" alt="">
    </div>
@endif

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
            @if ($establishment->photos->isNotEmpty())
                <h2>{{ __('Galerie photos') }}</h2>
                @include('partials.gallery', ['photos' => $establishment->photos, 'showAlbums' => false])
            @endif
        </div>
        <aside class="info-box">
            <p class="info-box__title">{{ __('Accès') }}</p>
            <p><x-icon name="map" :size="20" /> {{ $establishment->localized('address') }}</p>
            <p><x-icon name="phone" :size="20" /> <bdi dir="ltr">{{ $establishment->phone }}</bdi></p>
            <a href="{{ route('access') }}" class="btn btn--primary btn--block">{{ __('Plan d’accès') }}</a>
        </aside>
    </div>
</section>
@endsection
