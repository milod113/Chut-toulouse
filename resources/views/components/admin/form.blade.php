@props(['resource', 'model', 'title'])
<div class="admin-head">
    <h1>{{ $model->exists ? 'Modifier' : 'Ajouter' }} : {{ $title }}</h1>
    @can('admin')
        <a href="{{ route("admin.$resource.index") }}" class="link-more">Retour à la liste</a>
    @endcan
</div>
{{ $tabs ?? '' }}
<div class="admin-card">
    <form method="post" action="{{ $model->exists ? route("admin.$resource.update", $model) : route("admin.$resource.store") }}" class="admin-form" enctype="multipart/form-data">
        @csrf
        @if ($model->exists) @method('PUT') @endif
        {{ $slot }}
        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>
