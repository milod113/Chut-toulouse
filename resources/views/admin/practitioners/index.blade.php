@extends('layouts.admin')
@section('title', 'Professionnels')

@section('content')
<div class="admin-head">
    <h1>Professionnels</h1>
    <a href="{{ route('admin.practitioners.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Spécialité</th><th>Service</th><th></th></tr></thead>
        <tbody>
            @forelse ($practitioners as $practitioner)
                <tr>
                    <td>{{ $practitioner->full_name }}</td>
                    <td>{{ $practitioner->specialty }}</td>
                    <td>{{ $practitioner->service?->name }}</td>
                    <td><x-admin.actions resource="practitioners" :model="$practitioner" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun élément pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $practitioners->links('partials.pagination') }}
@endsection
