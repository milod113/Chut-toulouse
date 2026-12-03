@props(['resource', 'model', 'deletable' => true])
<div class="admin-actions">
    <a href="{{ route("admin.$resource.edit", $model) }}">Modifier</a>
    @if ($deletable)
        <form method="post" action="{{ route("admin.$resource.destroy", $model) }}" onsubmit="return confirm('Supprimer définitivement cet élément ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-link-danger">Supprimer</button>
        </form>
    @endif
</div>
