@extends('layouts.admin')
@section('title', 'Valeurs')

@section('content')
<div class="admin-head">
    <h1>Nos valeurs</h1>
    <a href="{{ route('admin.core-values.create') }}" class="btn btn--primary">Ajouter une valeur</a>
</div>
<p>La phrase de vision et les engagements envers les patients se modifient dans <a href="{{ route('admin.pages.edit', \App\Models\Page::VALUES) }}">Pages → Notre vision et nos valeurs</a>. C’est aussi là que la page se marque « validée ». <a href="{{ route('values') }}">Voir la page</a></p>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Position</th><th>Valeur</th><th>Gestes</th><th>Sur le site</th><th></th></tr></thead>
        <tbody>
            @forelse ($values as $value)
                <tr>
                    <td>{{ $value->sort_order }}</td>
                    <td>{{ $value->name }}</td>
                    <td>{{ count($value->behaviourList()) }}</td>
                    <td>{{ $value->is_visible ? 'Affichée' : 'Masquée' }}</td>
                    <td><x-admin.actions resource="core-values" :model="$value" /></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune valeur pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
