@props(['name', 'label', 'type' => 'text', 'required' => false])
<div class="field">
    <label for="contact-{{ $name }}">{{ $label }}@unless ($required) <small>({{ __('facultatif') }})</small>@endunless</label>
    @if ($type === 'textarea')
        <textarea id="contact-{{ $name }}" name="{{ $name }}" rows="7" dir="auto" @required($required) {{ $attributes }}>{{ old($name) }}</textarea>
    @elseif ($type === 'select')
        <select id="contact-{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes }}>{{ $slot }}</select>
    @else
        <input id="contact-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" @required($required) {{ $attributes }}>
    @endif
    @error($name)<p class="field__error" role="alert">{{ $message }}</p>@enderror
</div>
