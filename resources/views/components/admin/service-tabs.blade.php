@props(['service'])
<nav class="admin-tabs" aria-label="Rubriques du service">
    <a href="{{ route('admin.services.edit', $service) }}" @class(['is-active' => request()->routeIs('admin.services.edit')])>Présentation</a>
    @foreach (['units' => 'Unités', 'practitioners' => 'Personnel', 'acts' => 'Actes', 'works' => 'Travaux', 'publications' => 'Publications'] as $section => $label)
        <a href="{{ route("admin.services.$section.index", $service) }}" @class(['is-active' => request()->routeIs("admin.services.$section.*")])>{{ $label }} ({{ $service->$section()->count() }})</a>
    @endforeach
    <a href="{{ route('services.show', $service) }}">Voir la page</a>
</nav>
