@extends('layouts.admin')
@section('title', 'Pôles')

@section('content')
<div class="admin-head">
    <h1>Pôles</h1>
    <a href="{{ route('admin.poles.create') }}" class="btn btn--primary">Ajouter un pôle</a>
</div>
<p>Les services sont classés par pôle sur la page publique <a href="{{ route('services.index') }}">Services</a>, dans l’ordre de la colonne « Position ».</p>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Position</th><th>Pôle</th><th>Nom en arabe</th><th>Services</th><th></th></tr></thead>
        <tbody>
            @forelse ($poles as $pole)
                <tr>
                    <td>{{ $pole->sort_order }}</td>
                    <td>{{ $pole->name }}</td>
                    <td dir="rtl" lang="ar">{{ $pole->name_ar }}</td>
                    <td><a href="{{ route('admin.services.index', ['pole' => $pole->id]) }}">{{ $pole->services_count }}</a></td>
                    <td><x-admin.actions resource="poles" :model="$pole" :deletable="$pole->services_count === 0" /></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun pôle pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<p class="admin-help">Un pôle qui contient des services ne peut pas être supprimé : rattachez d’abord ses services à un autre pôle.</p>
@endsection
