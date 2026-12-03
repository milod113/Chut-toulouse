@extends('layouts.admin')
@section('title', $label.' · '.$service->name)

@section('content')
<div class="admin-head">
    <h1>{{ $service->name }}</h1>
    @can('admin')
        <a href="{{ route('admin.services.index') }}" class="link-more">Tous les services</a>
    @endcan
</div>
<x-admin.service-tabs :service="$service" />
@cannot('admin')
    <p class="admin-status">Vos modifications sont publiées après validation par l’administrateur. <a href="{{ route('admin.changes.index') }}">Voir mes demandes</a></p>
@endcannot
<div class="admin-head">
    <h2>{{ $label }}</h2>
    <a href="{{ route("admin.services.$section.create", $service) }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                @foreach ($columns as $heading => $value)
                    <th>{{ $heading }}</th>
                @endforeach
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($columns as $value)
                        <td>{{ $value($record) }}</td>
                    @endforeach
                    <td>
                        <div class="admin-actions">
                            <a href="{{ route("admin.services.$section.edit", [$service, $record->id]) }}">Modifier</a>
                            <form method="post" action="{{ route("admin.services.$section.destroy", [$service, $record->id]) }}" onsubmit="return confirm('Supprimer définitivement cet élément ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-link-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}">Aucun élément pour le moment. Une rubrique vide n’apparaît pas sur le site.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
