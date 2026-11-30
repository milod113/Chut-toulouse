@extends('layouts.app')
@section('title', 'Nos établissements')

@section('content')
<x-page-header title="Accéder à un établissement" subtitle="Adresses, accès et services de chaque site." :breadcrumb="['Établissements' => null]" />

<section class="section">
    <div class="container home-cards">
        @foreach ($establishments as $i => $e)
            <a href="{{ route('establishments.show', $e) }}" class="home-card home-card--{{ $i % 2 ? 'secondary' : 'primary' }}">
                <span class="home-card__media"><img src="{{ asset($e->image ?? 'images/card-etablissement.svg') }}" alt="" loading="lazy"></span>
                <span class="home-card__tile">
                    <span class="home-card__title">{{ $e->name }}<small>{{ $e->services_count }} services · {{ $e->address }}</small></span>
                    <x-icon name="arrow" class="home-card__arrow" :size="28" />
                </span>
            </a>
        @endforeach
    </div>
</section>
@endsection
