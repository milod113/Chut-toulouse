@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => []])
@php($current = $type === 'password' ? '' : old($name, $value))
<label>
    {{ $label }}
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" {{ $attributes->merge(['rows' => 5]) }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select name="{{ $name }}" {{ $attributes }}>
            <option value="">—</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" {{ $attributes }}>
    @endif
    @error($name)<span class="admin-error">{{ $message }}</span>@enderror
</label>
