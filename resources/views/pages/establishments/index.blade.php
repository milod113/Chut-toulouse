@extends('layouts.app')
@section('title', __('Nos établissements'))

@section('content')
<x-page-header :title="__('Accéder à un établissement')" :subtitle="__('Adresses, accès et services de chaque site.')" :breadcrumb="[__('Établissements') => null]" />

<section class="section">
    <div class="container home-cards">
        @foreach ($establishments as $i => $e)
            <a href="{{ route('establishments.show', $e) }}" class="home-card home-card--{{ $i % 2 ? 'secondary' : 'primary' }}">
                <span class="home-card__media"><img src="{{ asset($e->image) }}" alt="" loading="lazy"></span>
                <span class="home-card__tile">
                    <span class="home-card__title">{{ $e->localized('name') }}<small>{{ __(':count service(s)', ['count' => $e->services_count]) }} · {{ $e->localized('address') }}</small></span>
                    <x-icon name="arrow" class="home-card__arrow" :size="28" />
                </span>
            </a>
        @endforeach
    </div>
</section>
@endsection
