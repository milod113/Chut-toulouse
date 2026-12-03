@extends('layouts.admin')
@section('title', 'Messages et réclamations')

@section('content')
<div class="admin-head">
    <h1>Messages et réclamations</h1>
    <p>{{ $messages->total() }} message(s)</p>
</div>
<form method="get" class="admin-filters">
    <select name="nature" aria-label="Nature">
        <option value="">Toutes les natures</option>
        @foreach (\App\Models\ContactMessage::TYPES as $type)
            <option value="{{ $type }}" @selected(($filters['nature'] ?? null) === $type)>{{ $type }}</option>
        @endforeach
    </select>
    <select name="statut" aria-label="Statut">
        <option value="">Tous les statuts</option>
        @foreach (\App\Models\ContactMessage::STATUSES as $status)
            <option value="{{ $status }}" @selected(($filters['statut'] ?? null) === $status)>{{ $status }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn--primary">Filtrer</button>
</form>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Date</th><th>Référence</th><th>Nature</th><th>Objet</th><th>Expéditeur</th><th>Service</th><th>Statut</th></tr></thead>
        <tbody>
            @forelse ($messages as $message)
                <tr @class(['is-new' => $message->status === 'Nouveau'])>
                    <td>{{ $message->created_at->timezone('Africa/Algiers')->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.messages.show', $message) }}">{{ $message->reference }}</a></td>
                    <td>{{ $message->type }}</td>
                    <td dir="auto">{{ $message->subject }}</td>
                    <td dir="auto">{{ $message->name }}</td>
                    <td>{{ $message->service?->name }}</td>
                    <td>{{ $message->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Aucun message.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $messages->links('partials.pagination') }}
@endsection
