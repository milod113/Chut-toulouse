@extends('layouts.admin')
@section('title', 'Accueil')

@section('content')
<div class="admin-head">
    <h1>Cartes de l’accueil</h1>
    <a href="{{ route('admin.cards.create') }}" class="btn btn--primary">Ajouter une carte</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Position</th><th>Photo</th><th>Titre</th><th>Ouvre</th><th>Sur le site</th><th></th></tr></thead>
        <tbody>
            @forelse ($cards as $card)
                <tr>
                    <td>{{ $card->sort_order }}</td>
                    <td><img src="{{ asset($card->image ?? 'images/card-service.svg') }}" alt="" class="admin-thumb"></td>
                    <td>{{ $card->title }}</td>
                    <td><bdi dir="ltr">{{ $card->url }}</bdi></td>
                    <td>{{ $card->is_active ? 'Affichée' : 'Masquée' }}</td>
                    <td><x-admin.actions resource="cards" :model="$card" /></td>
                </tr>
            @empty
                <tr><td colspan="6">Aucune carte pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="admin-head admin-subtitle">
    <h2>Liens « En 1 clic »</h2>
    <a href="{{ route('admin.quick-links.create') }}" class="btn btn--primary">Ajouter un lien</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Position</th><th>Libellé</th><th>Ouvre</th><th></th></tr></thead>
        <tbody>
            @forelse ($quickLinks as $link)
                <tr>
                    <td>{{ $link->sort_order }}</td>
                    <td>{{ $link->label }}</td>
                    <td><bdi dir="ltr">{{ $link->url }}</bdi></td>
                    <td><x-admin.actions resource="quick-links" :model="$link" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun lien pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
