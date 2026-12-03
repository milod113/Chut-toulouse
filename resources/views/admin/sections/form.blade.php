@extends('layouts.admin')
@section('title', $label.' · '.$owner->name)

@section('content')
<div class="admin-head">
    <h1>{{ $owner->name }}</h1>
    <a href="{{ route("admin.$area.$section.index", $owner) }}" class="link-more">Retour à la liste</a>
</div>
<x-dynamic-component :component="'admin.'.($area === 'services' ? 'service' : 'direction').'-tabs'" :service="$owner" :direction="$owner" />
<div class="admin-card">
    <h2>{{ $record->exists ? 'Modifier' : 'Ajouter' }} : {{ $label }}</h2>
    <form method="post" enctype="multipart/form-data" class="admin-form" action="{{ $record->exists ? route("admin.$area.$section.update", [$owner, $record->id]) : route("admin.$area.$section.store", $owner) }}">
        @csrf
        @if ($record->exists) @method('PUT') @endif
        @if ($section === 'photos' && ! $record->exists)
            <label>
                Photos (20 maximum, 8 Mo chacune)
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
                @error('images')<span class="admin-error">{{ $message }}</span>@enderror
                @error('images.*')<span class="admin-error">{{ $message }}</span>@enderror
            </label>
            <p class="admin-help">Les photos sont réduites automatiquement. Vérifiez l’accord des personnes reconnaissables ; ne publiez aucun patient sans consentement écrit.</p>
        @endif
        @foreach ($fields as $name => $field)
            @continue($section === 'photos' && $name === 'image' && ! $record->exists)
            @php($type = $field['type'] ?? 'text')
            @if ($type === 'checkbox')
                <label class="admin-check">
                    <input type="checkbox" name="{{ $name }}" value="1" @checked(old('_token') ? old($name) : $record->$name)>
                    {{ $field['label'] }}
                </label>
            @elseif ($type === 'file')
                <label>
                    {{ $field['label'] }}
                    <input type="file" name="{{ $name }}">
                    @if ($record->$name)
                        <a href="{{ asset('storage/'.$record->$name) }}" target="_blank" rel="noopener">Voir le fichier actuel</a>
                    @endif
                    @error($name)<span class="admin-error">{{ $message }}</span>@enderror
                </label>
            @else
                <x-admin.field :name="$name" :label="$field['label']" :type="$type" :options="$field['options'] ?? []" :value="$record->$name instanceof \DateTimeInterface ? $record->$name->format('Y-m-d') : ($record->$name ?? ($name === 'sort_order' ? 0 : null))" :dir="($field['rtl'] ?? false) ? 'rtl' : 'auto'" :list="isset($field['suggestions']) ? $name.'-suggestions' : null" />
                @isset($field['suggestions'])
                    <datalist id="{{ $name }}-suggestions">
                        @foreach ($field['suggestions'] as $suggestion)
                            <option value="{{ $suggestion }}"></option>
                        @endforeach
                    </datalist>
                @endisset
            @endif
        @endforeach
        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>
@endsection
