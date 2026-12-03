@props(['model'])
<div class="admin-banner">
    @if ($model->banner)
        <img src="{{ $model->bannerUrl() }}" alt="Bannière actuelle" class="admin-preview">
    @endif
    <x-admin.field name="banner" :label="$model->banner ? 'Remplacer la photo de bannière' : 'Photo de bannière (format paysage, de préférence)'" type="file" accept="image/jpeg,image/png,image/webp" />
    @if ($model->banner)
        @can('admin')
            <label class="admin-check"><input type="checkbox" name="remove_banner" value="1"> Retirer la photo de bannière</label>
        @endcan
    @endif
    <p class="admin-help">Affichée en haut de la page publique. Évitez les patients reconnaissables.</p>
</div>
