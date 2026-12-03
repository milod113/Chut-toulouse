@extends('layouts.admin')
@section('title', 'Message '.$message->reference)

@section('content')
<div class="admin-head">
    <h1>{{ $message->type }} {{ $message->reference }}</h1>
    <a href="{{ route('admin.messages.index') }}" class="link-more">Retour à la liste</a>
</div>
<article class="admin-card admin-change">
    <h2 dir="auto">{{ $message->subject }}</h2>
    <p class="admin-help">
        Reçu le {{ $message->created_at->timezone('Africa/Algiers')->format('d/m/Y à H:i') }}
        ({{ $message->locale === 'ar' ? 'site en arabe' : 'site en français' }}){{ $message->service ? ', service : '.$message->service->name : '' }}
    </p>
    <p class="admin-message" dir="auto">{{ $message->message }}</p>
    <p><strong dir="auto">{{ $message->name }}</strong></p>
    @if ($message->email)
        <p>E-mail : <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Votre message '.$message->reference) }}">{{ $message->email }}</a></p>
    @endif
    @if ($message->phone)
        <p>Téléphone : <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a></p>
    @endif
</article>

<div class="admin-card">
    <h2>Suivi interne</h2>
    <form method="post" action="{{ route('admin.messages.update', $message) }}" class="admin-form">
        @csrf
        @method('PUT')
        <x-admin.field name="status" label="Statut" type="select" :options="array_combine(\App\Models\ContactMessage::STATUSES, \App\Models\ContactMessage::STATUSES)" :value="$message->status" required />
        <x-admin.field name="note" label="Note interne (jamais visible par l’expéditeur)" type="textarea" :value="$message->note" />
        <button type="submit" class="btn btn--primary">Enregistrer le suivi</button>
    </form>
    <form method="post" action="{{ route('admin.messages.destroy', $message) }}" class="admin-delete" onsubmit="return confirm('Supprimer définitivement ce message ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="admin-link-danger">Supprimer ce message</button>
    </form>
</div>
@endsection
