@extends('layouts.admin')
@section('title', 'Annonces')

@section('content')
<div class="admin-head">
    <h1>Annonces</h1>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn--primary">Ajouter</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Message</th><th>Importance</th><th>Période</th><th>Sur le site</th><th></th></tr></thead>
        <tbody>
            @forelse ($announcements as $announcement)
                <tr>
                    <td>{{ $announcement->message }}</td>
                    <td>{{ $announcement->level }}</td>
                    <td>{{ $announcement->starts_on?->format('d/m/Y') ?? 'dès maintenant' }} → {{ $announcement->ends_on?->format('d/m/Y') ?? 'sans fin' }}</td>
                    <td>{{ $announcement->isCurrent() ? 'Affichée' : 'Masquée' }}</td>
                    <td><x-admin.actions resource="announcements" :model="$announcement" /></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune annonce pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $announcements->links('partials.pagination') }}
@endsection
