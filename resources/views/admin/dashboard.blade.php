@extends('admin.layout')

@section('content')
<p class="welcome">Bonjour {{ auth()->user()->name }}, que souhaitez-vous modifier aujourd’hui ?</p>

<div class="stats">
    @foreach ($stats as $s)
        <a href="{{ route('admin.resource.index', $s['key']) }}" class="stat">
            <span class="stat__icon"><x-icon :name="$s['icon']" :size="26" /></span>
            <span class="stat__count">{{ $s['count'] }}</span>
            <span class="stat__label">{{ $s['label'] }}</span>
        </a>
    @endforeach
</div>

<div class="grid-2">
    <section class="panel">
        <div class="panel__head">
            <h2>Dernières actualités</h2>
            <a href="{{ route('admin.resource.create', 'actualites') }}" class="btn btn--small">+ Nouvelle actualité</a>
        </div>
        <ul class="simple-list">
            @forelse ($latestArticles as $a)
                <li>
                    <a href="{{ route('admin.resource.edit', ['actualites', $a->id]) }}">{{ $a->title }}</a>
                    <span class="muted">{{ $a->published_at?->translatedFormat('d M Y') }}</span>
                </li>
            @empty
                <li class="muted">Aucune actualité.</li>
            @endforelse
        </ul>
    </section>

    <section class="panel">
        <div class="panel__head"><h2>Raccourcis</h2></div>
        <div class="shortcuts">
            <a href="{{ route('admin.resource.index', 'cartes') }}">Modifier les cartes de l’accueil</a>
            <a href="{{ route('admin.resource.index', 'liens-rapides') }}">Modifier « En 1 clic »</a>
            <a href="{{ route('admin.resource.create', 'services') }}">Ajouter un service</a>
            <a href="{{ route('admin.resource.create', 'professionnels') }}">Ajouter un professionnel</a>
            <a href="{{ route('admin.profile') }}">Changer mon mot de passe</a>
        </div>
    </section>
</div>
@endsection
