@extends('layouts.admin')
@section('title', 'Établissements')

@section('content')
<div class="admin-head">
    <h1>Établissements</h1>
    <a href="{{ route('admin.establishments.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Adresse</th><th>Services</th><th></th></tr></thead>
        <tbody>
            @forelse ($establishments as $establishment)
                <tr>
                    <td>{{ $establishment->name }}</td>
                    <td>{{ $establishment->address }}</td>
                    <td>{{ $establishment->services_count }}</td>
                    <td><x-admin.actions resource="establishments" :model="$establishment" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun élément pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $establishments->links('partials.pagination') }}
@endsection
