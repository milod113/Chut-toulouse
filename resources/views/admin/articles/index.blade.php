@extends('layouts.admin')
@section('title', 'Actualités')

@section('content')
<div class="admin-head">
    <h1>Actualités</h1>
    <a href="{{ route('admin.articles.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Catégorie</th><th>Date</th><th></th></tr></thead>
        <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category }}</td>
                    <td>{{ $article->published_at?->format('d/m/Y') }}</td>
                    <td><x-admin.actions resource="articles" :model="$article" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun élément pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $articles->links('partials.pagination') }}
@endsection
