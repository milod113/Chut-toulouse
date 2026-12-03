@extends('layouts.admin')
@section('title', 'Pôle')

@section('content')
<x-admin.form resource="poles" :model="$pole" title="pôle">
    <x-admin.field name="name" label="Nom du pôle (ex. Chirurgie, Femme-mère-enfant)" :value="$pole->name" required />
    <x-admin.field name="name_ar" label="Nom en arabe" dir="rtl" lang="ar" :value="$pole->name_ar" />
    <x-admin.field name="sort_order" label="Position sur la page Services (le plus petit nombre en premier)" type="number" min="0" :value="$pole->sort_order" required />
    @if ($pole->exists && $pole->services->isNotEmpty())
        <p class="admin-help admin-help--top">Services de ce pôle : {{ $pole->services->pluck('name')->implode(', ') }}. Un nouveau nom s’affichera aussi sur leurs pages.</p>
    @endif
</x-admin.form>
@endsection
