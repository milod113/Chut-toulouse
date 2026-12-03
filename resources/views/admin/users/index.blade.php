@extends('layouts.admin')
@section('title', 'Comptes des chefs de service')

@section('content')
<div class="admin-head">
    <h1>Comptes des chefs de service</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Adresse e-mail</th><th>Service</th><th></th></tr></thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->service?->name ?? 'Aucun (accès bloqué)' }}</td>
                    <td><x-admin.actions resource="users" :model="$user" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun compte pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $users->links('partials.pagination') }}
@endsection
