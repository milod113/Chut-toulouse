@props(['action', 'value' => '', 'placeholder' => null])
@php($placeholder ??= __('Rechercher...'))
<form action="{{ $action }}" method="get" class="search-form" role="search">
    <input type="search" name="q" value="{{ $value }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
    {{ $slot }}
    <button type="submit" aria-label="{{ __('Lancer la recherche') }}"><x-icon name="search" /></button>
</form>
