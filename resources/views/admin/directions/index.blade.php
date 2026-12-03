@extends('layouts.admin')
@section('title', 'Directions')

@section('content')
<div class="admin-head">
    <h1>Directions</h1>
    <a href="{{ route('admin.directions.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Ordre</th><th>Nom</th><th></th></tr></thead>
        <tbody>
            @forelse ($directions as $direction)
                <tr>
                    <td>{{ $direction->sort_order }}</td>
                    <td>{{ $direction->name }}</td>
                    <td><x-admin.actions resource="directions" :model="$direction" /></td>
                </tr>
            @empty
                <tr><td colspan="3">Aucune direction pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $directions->links('partials.pagination') }}
@endsection
