@extends('layouts.app')
@section('title', 'Rechercher un personnel de santé')

@section('content')
<x-page-header title="Rechercher un personnel de santé" :breadcrumb="['Professionnels de santé' => null]">
    <x-search-form :action="route('practitioners')" :value="$q" placeholder="Nom, prénom ou spécialité" />
</x-page-header>

<section class="section">
    <div class="container">
        <p class="results-count">{{ $practitioners->total() }} professionnel(s)</p>
        <div class="list-grid">
            @forelse ($practitioners as $p)
                <x-list-card :href="$p->service ? route('services.show', $p->service) : '#'" :title="$p->full_name" :meta="$p->specialty">{{ $p->service?->name }}</x-list-card>
            @empty
                <p>Aucun résultat.</p>
            @endforelse
        </div>
        {{ $practitioners->links('partials.pagination') }}
    </div>
</section>
@endsection
