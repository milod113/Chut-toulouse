@extends('layouts.admin')
@section('title', 'Demandes de modification')

@section('content')
<div class="admin-head">
    <h1>@can('admin') Modifications à valider @else Mes demandes @endcan</h1>
    <p>{{ $pending->count() }} en attente</p>
</div>

@forelse ($pending as $change)
    <article class="admin-card admin-change">
        <h2>{{ \App\Models\ChangeRequest::ACTIONS[$change->action] }} · {{ \App\Models\ChangeRequest::SECTIONS[$change->section] }} : {{ $change->subject }}</h2>
        <p class="admin-help">{{ $change->owner()->name }}, envoyée par {{ $change->user?->name ?? 'compte supprimé' }} le {{ $change->updated_at->timezone('Africa/Algiers')->format('d/m/Y à H:i') }}</p>

        @if ($change->action === 'delete')
            <p><strong>Demande de suppression</strong> de cet élément.</p>
        @endif

        @if ($change->summary)
            <div class="admin-table-wrap">
                <table class="admin-table admin-diff">
                    <thead><tr><th>Champ</th>@if ($change->action === 'update')<th>En ligne</th>@endif<th>Proposé</th></tr></thead>
                    <tbody>
                        @foreach ($change->summary as $line)
                            <tr>
                                <td>{{ $line['label'] }}</td>
                                @if ($change->action === 'update')<td dir="auto">{{ $line['before'] === null || $line['before'] === '' ? '(vide)' : $line['before'] }}</td>@endif
                                <td dir="auto">{{ $line['after'] === '' ? '(vide)' : $line['after'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @foreach ($change->files ?? [] as $field => $path)
            <p><a href="{{ route('admin.changes.file', [$change, $field]) }}" target="_blank" rel="noopener">Voir le fichier proposé ({{ in_array($field, ['photo', 'image'], true) ? 'photo' : 'PDF' }})</a></p>
        @endforeach

        <div class="admin-change__actions">
            @can('admin')
                <form method="post" action="{{ route('admin.changes.approve', $change) }}">
                    @csrf
                    <button type="submit" class="btn btn--primary">Approuver et publier</button>
                </form>
                <form method="post" action="{{ route('admin.changes.reject', $change) }}" class="admin-change__reject">
                    @csrf
                    <input type="text" name="reason" maxlength="255" placeholder="Motif du refus (facultatif)" aria-label="Motif du refus">
                    <button type="submit" class="admin-link-danger">Refuser</button>
                </form>
            @else
                <form method="post" action="{{ route('admin.changes.cancel', $change) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-link-danger">Annuler ma demande</button>
                </form>
            @endcan
        </div>
    </article>
@empty
    <p>Aucune demande en attente.</p>
@endforelse

@if ($reviewed->isNotEmpty())
    <h2 class="admin-subtitle">Dernières décisions</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Date</th><th>Service ou direction</th><th>Demande</th><th>Décision</th><th>Motif</th></tr></thead>
            <tbody>
                @foreach ($reviewed as $change)
                    <tr>
                        <td>{{ $change->reviewed_at?->timezone('Africa/Algiers')->format('d/m/Y') }}</td>
                        <td>{{ $change->owner()->name }}</td>
                        <td>{{ \App\Models\ChangeRequest::ACTIONS[$change->action] }} · {{ $change->subject }}</td>
                        <td>{{ \App\Models\ChangeRequest::STATUSES[$change->status] }}</td>
                        <td>{{ $change->reason }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
