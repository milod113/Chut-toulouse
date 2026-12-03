<a href="{{ route('home') }}" class="logo" aria-label="{{ __(config('hopital.name')) }}">
    <img src="{{ asset(config('hopital.logo')) }}" alt="" class="logo__img">
    <span class="logo__text">
        <span class="logo__small">{{ __(config('hopital.baseline')) }}</span>
        <span class="logo__name">{{ __(config('hopital.short_name')) }}</span>
    </span>
</a>
