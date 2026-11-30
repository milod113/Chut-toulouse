@props(['href', 'title', 'meta' => null])
<a href="{{ $href }}" class="list-card">
    @if ($meta)<span class="list-card__meta">{{ $meta }}</span>@endif
    <span class="list-card__title">{{ $title }}</span>
    @if (trim($slot))<span class="list-card__text">{{ $slot }}</span>@endif
    <x-icon name="arrow" class="list-card__arrow" />
</a>
