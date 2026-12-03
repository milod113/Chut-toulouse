@extends('layouts.app')
@section('title', __('Rechercher un service médical'))

@section('content')
<x-page-header :title="__('Rechercher un service médical')" :breadcrumb="[__('Services') => null]">
    <x-search-form :action="route('services.index')" :value="$q" :placeholder="__('Cardiologie, pédiatrie, urgences...')">
        @if ($category)<input type="hidden" name="categorie" value="{{ $category }}">@endif
    </x-search-form>
</x-page-header>

<section class="section">
    <div class="container">
        <div class="chips">
            <a href="{{ route('services.index', array_filter(['q' => $q])) }}" @class(['chip', 'is-active' => ! $category])>{{ __('Tous') }}</a>
            @foreach ($categories as $c => $label)
                <a href="{{ route('services.index', array_filter(['q' => $q, 'categorie' => $c])) }}" @class(['chip', 'is-active' => $category === $c])>{{ $label }}</a>
            @endforeach
        </div>

        <p class="results-count">{{ __(':count service(s)', ['count' => $services->total()]) }}</p>

        <div class="list-grid">
            @forelse ($services as $s)
                <x-list-card :href="route('services.show', $s)" :title="$s->localized('name')" :meta="$s->localized('category')">{{ $s->establishment?->localized('name') }}</x-list-card>
            @empty
                <p>{{ __('Aucun service ne correspond à votre recherche.') }}</p>
            @endforelse
        </div>

        {{ $services->links('partials.pagination') }}
    </div>
</section>
@endsection
