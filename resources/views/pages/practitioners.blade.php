@extends('layouts.app')
@section('title', __('Rechercher un personnel de santé'))

@section('content')
<x-page-header :title="__('Rechercher un personnel de santé')" :breadcrumb="[__('Professionnels de santé') => null]">
    <x-search-form :action="route('practitioners')" :value="$q" :placeholder="__('Nom, prénom ou spécialité')" />
</x-page-header>

<section class="section">
    <div class="container">
        <p class="results-count">{{ __(':count professionnel(s)', ['count' => $practitioners->total()]) }}</p>
        <div class="list-grid">
            @forelse ($practitioners as $p)
                <x-list-card :href="$p->service ? route('services.show', $p->service) : '#'" :title="$p->full_name" :meta="__((string) $p->specialty)">{{ $p->service?->localized('name') }}</x-list-card>
            @empty
                <p>{{ $q === '' ? __('L’annuaire des professionnels n’est pas encore disponible.') : __('Aucun résultat.') }}</p>
            @endforelse
        </div>
        {{ $practitioners->links('partials.pagination') }}
    </div>
</section>
@endsection
