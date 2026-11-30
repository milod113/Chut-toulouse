@extends('admin.layout')
@php $title = ($item->exists ? 'Modifier ' : 'Ajouter ') . $r['singular']; @endphp
@section('title', $title)
@section('heading', ucfirst($title))
@section('actions')
    <a href="{{ route('admin.resource.index', $r['key']) }}" class="btn btn--ghost">← Retour à la liste</a>
@endsection

@section('content')
<form method="post" enctype="multipart/form-data" class="panel form"
      action="{{ $item->exists ? route('admin.resource.update', [$r['key'], $item->id]) : route('admin.resource.store', $r['key']) }}">
    @csrf
    @if ($item->exists) @method('put') @endif

    @foreach ($r['fields'] as $name => $field)
        @php
            $value = old($name, $item->{$name});
            if ($field['type'] === 'date' && $value instanceof \DateTimeInterface) { $value = $value->format('Y-m-d'); }
        @endphp

        @if ($field['type'] === 'checkbox')
            <label class="check">
                <input type="hidden" name="{{ $name }}" value="0">
                <input type="checkbox" name="{{ $name }}" value="1" @checked($value)> {{ $field['label'] }}
            </label>
            @continue
        @endif

        <div class="field">
            <label for="f-{{ $name }}">{{ $field['label'] }}@if (str_contains($field['rules'] ?? '', 'required')) <abbr title="obligatoire">*</abbr>@endif</label>

            @switch($field['type'])
                @case('textarea')
                    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="5">{{ $value }}</textarea>
                    @break
                @case('html')
                    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="12" class="mono">{{ $value }}</textarea>
                    @break
                @case('select')
                    <select id="f-{{ $name }}" name="{{ $name }}">
                        @foreach ($options[$name] as $optValue => $optLabel)
                            <option value="{{ $optValue }}" @selected((string) $value === (string) $optValue)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                    @break
                @case('icon')
                    <div class="icon-picker">
                        @foreach (config('admin.icons') as $icon)
                            <label>
                                <input type="radio" name="{{ $name }}" value="{{ $icon }}" @checked($value === $icon)>
                                <span title="{{ $icon }}"><x-icon :name="$icon" :size="24" /></span>
                            </label>
                        @endforeach
                    </div>
                    @break
                @case('image')
                    <div class="image-field">
                        @if ($item->{$name})
                            <img src="{{ asset($item->{$name}) }}" alt="" class="image-field__preview">
                        @endif
                        <div>
                            <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/*">
                            <small class="muted">JPG, PNG, GIF ou WebP, 4 Mo maximum.</small>
                            @if ($item->{$name})
                                <label class="check check--small"><input type="checkbox" name="{{ $name }}_remove" value="1"> Retirer l’image</label>
                            @endif
                        </div>
                    </div>
                    @break
                @default
                    <input id="f-{{ $name }}" type="{{ $field['type'] === 'number' ? 'number' : ($field['type'] === 'date' ? 'date' : 'text') }}" name="{{ $name }}" value="{{ $value }}">
            @endswitch

            @error($name)<small class="field__error">{{ $message }}</small>@enderror
        </div>
    @endforeach

    <div class="form__actions">
        <button type="submit" class="btn btn--primary">Enregistrer</button>
        <a href="{{ route('admin.resource.index', $r['key']) }}" class="btn btn--ghost">Annuler</a>
    </div>
</form>
@endsection
