@extends('layouts.admin')
@section('title', 'Réglages')

@php
    $labels = [
        'name' => 'Nom de l’établissement',
        'short_name' => 'Nom court (à côté du logo)',
        'baseline' => 'Type d’établissement (au-dessus du nom court)',
        'address' => 'Adresse postale',
        'hero_line_1' => 'Grand titre de l’accueil, première ligne',
        'hero_line_2' => 'Grand titre de l’accueil, seconde ligne (en couleur)',
    ];
    $figures = array_values(config('hopital.figures') ?? []);
    $rows = min(12, max(6, count($figures) + 1));
@endphp

@section('content')
<div class="admin-head">
    <h1>Réglages</h1>
</div>
<div class="admin-card">
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <p class="admin-error" role="alert">Rien n’a été enregistré : corrigez les champs signalés.</p>
        @endif

        <h2>Identité</h2>
        @foreach (['name', 'short_name', 'baseline'] as $key)
            <x-admin.field :name="$key" :label="$labels[$key]" :value="config('hopital.'.$key)" required />
            <x-admin.field :name="$key.'_ar'" :label="$labels[$key].' en arabe'" dir="rtl" lang="ar" :value="\App\Models\Setting::arabic($key)" />
        @endforeach
        <img src="{{ asset(config('hopital.logo')) }}" alt="Logo actuel" class="admin-logo">
        <x-admin.field name="logo" label="Nouveau logo (PNG, JPG ou WebP, 2 Mo maximum)" type="file" accept="image/png,image/jpeg,image/webp" />

        <h2>Coordonnées</h2>
        <x-admin.field name="phone" label="Téléphone du standard" :value="config('hopital.phone')" required dir="ltr" />
        <x-admin.field name="fax" label="Fax (facultatif)" :value="config('hopital.fax')" dir="ltr" />
        <x-admin.field name="email" label="Adresse e-mail" type="email" :value="config('hopital.email')" required />
        <x-admin.field name="address" :label="$labels['address']" :value="config('hopital.address')" required />
        <x-admin.field name="address_ar" :label="$labels['address'].' en arabe'" dir="rtl" lang="ar" :value="\App\Models\Setting::arabic('address')" />

        <h2>Titre de la page d’accueil</h2>
        @foreach (['hero_line_1', 'hero_line_2'] as $key)
            <x-admin.field :name="$key" :label="$labels[$key]" :value="config('hopital.'.$key)" required />
            <x-admin.field :name="$key.'_ar'" :label="$labels[$key].' en arabe'" dir="rtl" lang="ar" :value="\App\Models\Setting::arabic($key)" />
        @endforeach

        <h2>Le CHU en chiffres</h2>
        <p class="admin-help">Videz le chiffre et le libellé d’une ligne pour la retirer.</p>
        @for ($i = 0; $i < $rows; $i++)
            @php
                $figure = $figures[$i] ?? [];
                $label = $figure['label'] ?? '';
                $translation = $label === '' ? '' : (string) trans($label, [], 'ar');
                $arabic = $figure['label_ar'] ?? ($translation === $label ? '' : $translation);
            @endphp
            <fieldset class="admin-row">
                <legend>Ligne {{ $i + 1 }}</legend>
                <label>Chiffre <input name="figures[{{ $i }}][value]" value="{{ old("figures.$i.value", $figure['value'] ?? '') }}" dir="ltr">
                    @error("figures.$i.value")<span class="admin-error">{{ $message }}</span>@enderror</label>
                <label>Libellé <input name="figures[{{ $i }}][label]" value="{{ old("figures.$i.label", $label) }}">
                    @error("figures.$i.label")<span class="admin-error">{{ $message }}</span>@enderror</label>
                <label>Libellé en arabe <input name="figures[{{ $i }}][label_ar]" value="{{ old("figures.$i.label_ar", $arabic) }}" dir="rtl" lang="ar"></label>
            </fieldset>
        @endfor

        <h2>Réseaux sociaux</h2>
        @foreach (\App\Models\Setting::SOCIAL as $network)
            <label>{{ $network }} (adresse complète)
                <input type="url" name="social[{{ $network }}]" value="{{ old("social.$network", config("hopital.social.$network")) }}" dir="ltr">
                @error("social.$network")<span class="admin-error">{{ $message }}</span>@enderror
            </label>
        @endforeach

        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>
@endsection
