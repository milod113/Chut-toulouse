@extends('layouts.admin')
@section('title', 'Page')

@section('content')
<x-admin.form resource="pages" :model="$page" title="page">
    <x-admin.field name="title" label="Titre" :value="$page->title" required />
    <x-admin.field name="section" label="Rubrique" type="select" :options="array_combine(\App\Models\Page::SECTIONS, \App\Models\Page::SECTIONS)" :value="$page->section" />
    <x-admin.field name="summary" label="Phrase d’introduction" :value="$page->summary" />
    <x-admin.field name="phones" label="Numéros à appeler, un par ligne : Libellé | numéro" type="textarea" rows="6" :value="$page->phones" />
    <x-admin.field name="content" label="Texte de la page" type="textarea" rows="22" :value="$page->content" required />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="title_ar" label="Titre" dir="rtl" lang="ar" :value="$page->title_ar" />
        <x-admin.field name="summary_ar" label="Phrase d’introduction" dir="rtl" lang="ar" :value="$page->summary_ar" />
        <x-admin.field name="phones_ar" label="Numéros : Libellé | numéro" dir="rtl" lang="ar" :value="$page->phones_ar" type="textarea" rows="6" />
        <x-admin.field name="content_ar" label="Texte de la page" dir="rtl" lang="ar" :value="$page->content_ar" type="textarea" rows="22" />
    </fieldset>
    <p class="admin-help">Mise en forme : <code>## Titre</code> pour un intertitre, <code>- élément</code> pour une liste, <code>1. étape</code> pour des étapes, <code>[texte](/pages/urgences)</code> pour un lien. <code>**texte**</code> pour du gras. Laissez une ligne vide entre deux paragraphes.</p>
    <label class="admin-check">
        <input type="checkbox" name="is_validated" value="1" @checked(old('_token') ? old('is_validated') : $page->is_validated)>
        Contenu validé par l’établissement, en français et en arabe (retire le bandeau « en cours de validation »)
    </label>
</x-admin.form>
@endsection
