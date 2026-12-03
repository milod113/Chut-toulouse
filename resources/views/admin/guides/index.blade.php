@extends('layouts.admin')
@section('title', 'Guides patients')

@section('content')
<div class="admin-head">
    <h1>Guides patients</h1>
    <a href="{{ route('admin.guides.create') }}" class="btn btn--primary">Ajouter un guide</a>
</div>
<p>Les chefs de service peuvent aussi proposer des guides depuis l’onglet « Guides patients » de leur service. <a href="{{ route('guides') }}">Voir la page</a></p>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Service</th><th>Type</th><th>Fichiers</th><th></th></tr></thead>
        <tbody>
            @forelse ($guides as $guide)
                <tr>
                    <td>{{ $guide->title }}</td>
                    <td>{{ $guide->service?->name ?? 'Tout l’hôpital' }}</td>
                    <td>{{ $guide->type }}</td>
                    <td>{{ implode(' + ', array_filter([$guide->file ? 'français' : null, $guide->file_ar ? 'arabe' : null])) ?: 'aucun (non publié)' }}</td>
                    <td><x-admin.actions resource="guides" :model="$guide" /></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun guide pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $guides->links('partials.pagination') }}
@endsection
