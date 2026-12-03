@extends('layouts.admin')
@section('title', 'Actualité')

@section('content')
<x-admin.form resource="articles" :model="$article" title="actualité">
    <x-admin.field name="title" label="Titre" :value="$article->title" required />
    <x-admin.field name="direction_id" label="Direction concernée (facultatif)" type="select" :options="\App\Models\Direction::orderBy('name')->pluck('name', 'id')" :value="$article->direction_id" />
    <x-admin.field name="category" label="Catégorie" :value="$article->category" />
    <x-admin.field name="published_at" label="Date de publication" type="date" :value="$article->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')" required />
    <x-admin.field name="image" label="Image" :value="$article->image" type="select" :options="$images" required />
    <x-admin.field name="excerpt" label="Résumé" :value="$article->excerpt" type="textarea" rows="3" />
    <x-admin.field name="content" label="Texte" type="textarea" rows="12" :value="$content" required />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="title_ar" label="Titre" dir="rtl" lang="ar" :value="$article->title_ar" />
        <x-admin.field name="category_ar" label="Catégorie" dir="rtl" lang="ar" :value="$article->category_ar" />
        <x-admin.field name="excerpt_ar" label="Résumé" dir="rtl" lang="ar" :value="$article->excerpt_ar" type="textarea" rows="3" />
        <x-admin.field name="content_ar" label="Texte" dir="rtl" lang="ar" :value="$contentAr" type="textarea" rows="12" />
    </fieldset>
</x-admin.form>
@endsection
