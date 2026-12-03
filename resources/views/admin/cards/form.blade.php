@extends('layouts.admin')
@section('title', 'Carte de l’accueil')

@section('content')
<x-admin.form resource="cards" :model="$card" title="carte de l’accueil">
    <x-admin.field name="title" label="Titre" :value="$card->title" required />
    <x-admin.field name="title_ar" label="Titre en arabe" dir="rtl" lang="ar" :value="$card->title_ar" />
    <x-admin.link :destinations="$destinations" :value="$card->url" />
    @if ($card->image)
        <img src="{{ asset($card->image) }}" alt="Photo actuelle" class="admin-preview">
    @endif
    <x-admin.field name="photo" :label="$card->exists ? 'Nouvelle photo (laisser vide pour garder l’actuelle)' : 'Photo'" type="file" accept="image/jpeg,image/png,image/webp" />
    <x-admin.field name="color" label="Couleur de la tuile" type="select" :options="\App\Models\HomeCard::COLORS" :value="$card->color" required />
    <x-admin.field name="sort_order" label="Position (le plus petit nombre en premier)" type="number" min="0" :value="$card->sort_order" required />
    <label class="admin-check">
        <input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $card->is_active)>
        Afficher cette carte sur le site
    </label>
    <fieldset class="admin-arabic">
        <legend>Crédit de la photo (affiché dans « Crédits photos »)</legend>
        <p class="admin-help">Obligatoire pour la plupart des photos trouvées sur internet. Pour une photo de l’hôpital, ces champs peuvent rester vides.</p>
        <x-admin.field name="credit_author" label="Auteur" :value="$card->credit_author" />
        <x-admin.field name="credit_title" label="Titre de la photo" :value="$card->credit_title" />
        <x-admin.field name="credit_licence" label="Licence (ex. CC BY-SA 4.0)" :value="$card->credit_licence" />
        <x-admin.field name="credit_licence_url" label="Adresse de la licence" type="url" :value="$card->credit_licence_url" />
        <x-admin.field name="credit_source" label="Adresse de la photo d’origine" type="url" :value="$card->credit_source" />
    </fieldset>
</x-admin.form>
@endsection
