@extends('layouts.app')
@section('title', $establishment->name)

@section('content')
<x-page-header :title="$establishment->name" :subtitle="$establishment->address" :breadcrumb="['Établissements' => route('establishments.index'), $establishment->name => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            <p>{{ $establishment->description }}</p>
            <h2>Services présents sur ce site</h2>
            <div class="list-grid list-grid--2">
                @foreach ($establishment->services as $s)
                    <x-list-card :href="route('services.show', $s)" :title="$s->name" :meta="$s->category" />
                @endforeach
            </div>
        </div>
        <aside class="info-box">
            <p class="info-box__title">Accès</p>
            <p><x-icon name="map" :size="20" /> {{ $establishment->address }}</p>
            <p><x-icon name="phone" :size="20" /> {{ $establishment->phone }}</p>
            <a href="https://www.openstreetmap.org/search?query={{ urlencode($establishment->address) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">Voir sur la carte</a>
        </aside>
    </div>
</section>
@endsection
