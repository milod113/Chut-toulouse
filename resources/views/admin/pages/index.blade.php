@extends('layouts.admin')
@section('title', 'Pages')

@section('content')
<div class="admin-head">
    <h1>Pages</h1>
    <a href="{{ route('admin.pages.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Adresse</th><th>État</th><th></th></tr></thead>
        <tbody>
            @forelse ($pages as $page)
                <tr>
                    <td>{{ $page->title }}</td>
                    <td><a href="{{ route('pages.show', $page) }}">/pages/{{ $page->slug }}</a></td>
                    <td>{{ $page->is_validated ? 'Validée' : 'À valider' }}</td>
                    <td><x-admin.actions resource="pages" :model="$page" :deletable="! $page->is_locked" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune page pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $pages->links('partials.pagination') }}
@endsection
