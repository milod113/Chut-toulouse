@extends('layouts.admin')
@section('title', $label.' · '.$service->name)

@section('content')
<div class="admin-head">
    <h1>{{ $service->name }}</h1>
    <a href="{{ route("admin.services.$section.index", $service) }}" class="link-more">Retour à la liste</a>
</div>
<x-admin.service-tabs :service="$service" />
<div class="admin-card">
    <h2>{{ $record->exists ? 'Modifier' : 'Ajouter' }} : {{ $label }}</h2>
    <form method="post" enctype="multipart/form-data" class="admin-form" action="{{ $record->exists ? route("admin.services.$section.update", [$service, $record->id]) : route("admin.services.$section.store", $service) }}">
        @csrf
        @if ($record->exists) @method('PUT') @endif
        @foreach ($fields as $name => $field)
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
                <x-admin.field :name="$name" :label="$field['label']" :type="$type" :options="$field['options'] ?? []" :value="$record->$name ?? ($name === 'sort_order' ? 0 : null)" :dir="($field['rtl'] ?? false) ? 'rtl' : 'auto'" :list="isset($field['suggestions']) ? $name.'-suggestions' : null" />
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
