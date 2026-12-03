@props(['card'])
<a href="{{ $card->url }}" class="home-card home-card--{{ $card->color }}">
    <span class="home-card__media">
        <img src="{{ asset($card->image ?? 'images/card-service.svg') }}" alt="" loading="lazy">
    </span>
    <span class="home-card__tile">
        <span class="home-card__title">{{ $card->translated('title') }}</span>
        <x-icon name="arrow" class="home-card__arrow" :size="28" />
    </span>
</a>
