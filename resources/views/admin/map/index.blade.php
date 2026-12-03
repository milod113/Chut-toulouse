@extends('layouts.admin')
@section('title', 'Plan d’accès')

@section('content')
<div class="admin-head">
    <h1>Plan d’accès</h1>
    <a href="{{ route('access') }}" class="link-more">Voir la page</a>
</div>

<div class="admin-card">
    <h2>Plan et position</h2>
    <form method="post" action="{{ route('admin.map-points.plan') }}" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')
        @if (config('hopital.site_plan'))
            <div class="site-plan site-plan--admin">@include('partials.site-plan', ['points' => $points])</div>
        @endif
        <x-admin.field name="plan" :label="config('hopital.site_plan') ? 'Remplacer l’image du plan' : 'Image du plan du site (vue de dessus, PNG ou JPG)'" type="file" accept="image/jpeg,image/png,image/webp" />
        @if (config('hopital.site_plan'))
            <label class="admin-check"><input type="checkbox" name="remove_plan" value="1"> Retirer l’image du plan</label>
            <p class="admin-help">Si vous changez d’image, vérifiez ensuite la place de chaque repère.</p>
        @endif
        <x-admin.field name="map_latitude" label="Latitude de l’entrée principale (ex. 34.8888)" :value="config('hopital.map_latitude')" inputmode="decimal" dir="ltr" />
        <x-admin.field name="map_longitude" label="Longitude de l’entrée principale (ex. -1.3150)" :value="config('hopital.map_longitude')" inputmode="decimal" dir="ltr" />
        <p class="admin-help">Dans Google Maps, faites un clic droit sur l’entrée du CHU : les deux nombres affichés en premier sont la latitude et la longitude. Sans position, l’itinéraire est calculé à partir de l’adresse.</p>
        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>

<div class="admin-head admin-subtitle">
    <h2>Repères</h2>
    <a href="{{ route('admin.map-points.create') }}" class="btn btn--primary">Ajouter un repère</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>N°</th><th>Nature</th><th>Nom</th><th>Sur le plan</th><th></th></tr></thead>
        <tbody>
            @forelse ($points as $point)
                <tr>
                    <td>{{ $point->number }}</td>
                    <td>{{ \App\Models\MapPoint::KINDS[$point->kind] ?? $point->kind }}</td>
                    <td>{{ $point->name }}</td>
                    <td>{{ $point->isPlaced() ? 'Placé' : 'Non placé (liste seulement)' }}</td>
                    <td><x-admin.actions resource="map-points" :model="$point" /></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun repère. Ajoutez les entrées, les urgences, les pavillons et les parkings.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<p class="admin-help">Les numéros suivent l’ordre de la légende : urgences, entrées, pavillons, parkings, autres.</p>
@endsection
