@extends('layouts.admin')
@section('title', 'Menu')

@php($name = ['section' => 'rubrique du menu', 'column' => 'colonne du menu', 'link' => 'lien du menu'][$kind])

@section('content')
<x-admin.form resource="menu-items" :model="$item" :title="$name">
    @unless ($item->exists)
        <input type="hidden" name="location" value="{{ $item->location }}">
        <input type="hidden" name="parent_id" value="{{ $item->parent_id }}">
    @endunless
    <x-admin.field name="label" label="Libellé" :value="$item->label" required />
    <x-admin.field name="label_ar" label="Libellé en arabe" dir="rtl" lang="ar" :value="$item->label_ar" />
    @if ($parents)
        <x-admin.field name="parent_id" label="Placé dans" type="select" :options="$parents" :value="$item->parent_id" required />
    @endif
    @if ($kind === 'link')
        <x-admin.link :destinations="$destinations" :value="$item->url" />
    @endif
    <x-admin.field name="sort_order" label="Position (le plus petit nombre en premier)" type="number" min="0" :value="$item->sort_order" required />
</x-admin.form>
@endsection
