@extends('layouts.admin')
@section('title', $label.' · '.$owner->name)

@section('content')
<div class="admin-head">
    <h1>{{ $owner->name }}</h1>
    @can('admin')
        <a href="{{ route("admin.$area.index") }}" class="link-more">Retour à la liste des {{ $area === 'services' ? 'services' : 'directions' }}</a>
    @endcan
</div>
<x-dynamic-component :component="'admin.'.($area === 'services' ? 'service' : 'direction').'-tabs'" :service="$owner" :direction="$owner" />
@cannot('admin')
    <p class="admin-status">Vos modifications sont publiées après validation par l’administrateur. <a href="{{ route('admin.changes.index') }}">Voir mes demandes</a></p>
@endcannot
<div class="admin-head">
    <h2>{{ $label }}</h2>
    <a href="{{ route("admin.$area.$section.create", $owner) }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                @if ($section === 'photos')<th>Aperçu</th>@endif
                @foreach ($columns as $heading => $value)
                    <th>{{ $heading }}</th>
                @endforeach
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    @if ($section === 'photos')<td><img src="{{ asset('storage/'.$record->image) }}" alt="" class="admin-thumb" loading="lazy"></td>@endif
                    @foreach ($columns as $value)
                        <td>{{ $value($record) }}</td>
                    @endforeach
                    <td>
                        <div class="admin-actions">
                            <a href="{{ route("admin.$area.$section.edit", [$owner, $record->id]) }}">Modifier</a>
                            <form method="post" action="{{ route("admin.$area.$section.destroy", [$owner, $record->id]) }}" onsubmit="return confirm('Supprimer définitivement cet élément ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-link-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 2 }}">Aucun élément pour le moment. Une rubrique vide n’apparaît pas sur le site.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
