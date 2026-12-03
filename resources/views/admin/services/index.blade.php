@extends('layouts.admin')
@section('title', 'Services')

@section('content')
<div class="admin-head">
    <h1>Services</h1>
    <a href="{{ route('admin.services.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Pôle</th><th>Établissement</th><th></th></tr></thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category }}</td>
                    <td>{{ $service->establishment?->name }}</td>
                    <td><x-admin.actions resource="services" :model="$service" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun élément pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $services->links('partials.pagination') }}
@endsection
