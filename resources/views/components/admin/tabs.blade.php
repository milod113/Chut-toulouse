@props(['area', 'owner', 'sections'])
<nav class="admin-tabs" aria-label="Rubriques">
    <a href="{{ route("admin.$area.edit", $owner) }}" @class(['is-active' => request()->routeIs("admin.$area.edit")])>Présentation</a>
    @foreach ($sections as $section => $label)
        <a href="{{ route("admin.$area.$section.index", $owner) }}" @class(['is-active' => request()->routeIs("admin.$area.$section.*")])>{{ $label }} ({{ $owner->$section()->count() }})</a>
    @endforeach
    <a href="{{ route("$area.show", $owner) }}">Voir la page</a>
</nav>
