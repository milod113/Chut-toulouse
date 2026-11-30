@extends('layouts.app')
@section('title', 'Rechercher un service médical')

@section('content')
<x-page-header title="Rechercher un service médical" :breadcrumb="['Services' => null]">
    <x-search-form :action="route('services.index')" :value="$q" placeholder="Cardiologie, pédiatrie, urgences...">
        @if ($category)<input type="hidden" name="categorie" value="{{ $category }}">@endif
    </x-search-form>
</x-page-header>

<section class="section">
    <div class="container">
        <div class="chips">
            <a href="{{ route('services.index', array_filter(['q' => $q])) }}" @class(['chip', 'is-active' => ! $category])>Tous</a>
            @foreach ($categories as $c)
                <a href="{{ route('services.index', array_filter(['q' => $q, 'categorie' => $c])) }}" @class(['chip', 'is-active' => $category === $c])>{{ $c }}</a>
            @endforeach
        </div>

        <p class="results-count">{{ $services->total() }} service(s)</p>

        <div class="list-grid">
            @forelse ($services as $s)
                <x-list-card :href="route('services.show', $s)" :title="$s->name" :meta="$s->category">{{ $s->establishment?->name }}</x-list-card>
            @empty
                <p>Aucun service ne correspond à votre recherche.</p>
            @endforelse
        </div>

        {{ $services->links('partials.pagination') }}
    </div>
</section>
@endsection
