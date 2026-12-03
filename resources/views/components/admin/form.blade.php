@props(['resource', 'model', 'title'])
<div class="admin-head">
    <h1>{{ $model->exists ? 'Modifier' : 'Ajouter' }} : {{ $title }}</h1>
    <a href="{{ route("admin.$resource.index") }}" class="link-more">Retour à la liste</a>
</div>
{{ $tabs ?? '' }}
<div class="admin-card">
    <form method="post" action="{{ $model->exists ? route("admin.$resource.update", $model) : route("admin.$resource.store") }}" class="admin-form">
        @csrf
        @if ($model->exists) @method('PUT') @endif
        {{ $slot }}
        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>
