@extends('layouts.admin')
@section('title', 'Repère du plan')

@section('content')
<x-admin.form resource="map-points" :model="$point" title="repère du plan">
    <x-admin.field name="kind" label="Nature" type="select" :options="\App\Models\MapPoint::KINDS" :value="$point->kind" required />
    <x-admin.field name="name" label="Nom (ex. Pavillon A, Entrée principale)" :value="$point->name" required />
    <x-admin.field name="description" label="Précision (facultative : services présents, horaires d’ouverture…)" :value="$point->description" />
    @if (config('hopital.site_plan'))
        <div>
            <p class="admin-help admin-help--top">Cliquez sur le plan à l’endroit du repère.</p>
            <div class="site-plan site-plan--admin site-plan--picker" data-plan-picker>
                <div class="site-plan__canvas" dir="ltr">
                    <img src="{{ asset(config('hopital.site_plan')) }}" alt="Plan du site">
                    <span class="site-plan__pin site-plan__pin--{{ $point->kind }}" data-plan-pin @if (! $point->isPlaced()) hidden @endif style="left: {{ $point->x ?? 0 }}%; top: {{ $point->y ?? 0 }}%">•</span>
                </div>
            </div>
        </div>
    @else
        <p class="admin-help admin-help--top">Ajoutez d’abord l’image du plan pour placer ce repère. Sans plan, il apparaît dans la liste seulement.</p>
    @endif
    <div class="admin-pair">
        <x-admin.field name="x" label="Position horizontale (%)" type="number" step="0.01" min="0" max="100" :value="$point->x" data-plan-x />
        <x-admin.field name="y" label="Position verticale (%)" type="number" step="0.01" min="0" max="100" :value="$point->y" data-plan-y />
    </div>
    <x-admin.field name="sort_order" label="Position dans la liste (le plus petit nombre en premier)" type="number" min="0" :value="$point->sort_order" required />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative)</legend>
        <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$point->name_ar" />
        <x-admin.field name="description_ar" label="Précision" dir="rtl" lang="ar" :value="$point->description_ar" />
    </fieldset>
</x-admin.form>
@endsection
