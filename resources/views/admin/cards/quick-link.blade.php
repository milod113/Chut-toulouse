@extends('layouts.admin')
@section('title', 'Lien « En 1 clic »')

@section('content')
<x-admin.form resource="quick-links" :model="$quickLink" title="lien « En 1 clic »">
    <x-admin.field name="label" label="Libellé" :value="$quickLink->label" required />
    <x-admin.field name="label_ar" label="Libellé en arabe" dir="rtl" lang="ar" :value="$quickLink->label_ar" />
    <x-admin.link :destinations="$destinations" :value="$quickLink->url" />
    <x-admin.field name="icon" label="Icône" type="select" :options="\App\Models\QuickLink::ICONS" :value="$quickLink->icon" required />
    <x-admin.field name="sort_order" label="Position (le plus petit nombre en premier)" type="number" min="0" :value="$quickLink->sort_order" required />
</x-admin.form>
@endsection
