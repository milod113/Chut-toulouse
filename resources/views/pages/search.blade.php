@extends('layouts.app')
@section('title', __('Recherche'))

@section('content')
<x-page-header :title="__('Recherche')" :breadcrumb="[__('Recherche') => null]">
    <x-search-form :action="route('search')" :value="$q" :placeholder="__('Un service, un médecin, un établissement...')" />
</x-page-header>

<section class="section">
    <div class="container">
        @if ($q === '')
            <p>{{ __('Saisissez un mot-clé pour lancer la recherche.') }}</p>
        @else
            @php $total = collect($results)->sum(fn ($r) => $r->count()); @endphp
            <p class="results-count">{{ __(':count résultat(s) pour « :query »', ['count' => $total, 'query' => $q]) }}</p>
            @foreach ($results as $group => $items)
                @if ($items->isNotEmpty())
                    <h2 class="section__title section__title--sm">{{ __($group) }}</h2>
                    <div class="list-grid">
                        @foreach ($items as $item)
                            <x-list-card :href="$item['url']" :title="$item['title']" :meta="$item['meta']" />
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</section>
@endsection
