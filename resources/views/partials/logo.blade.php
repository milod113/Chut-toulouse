<a href="{{ route('home') }}" class="logo" aria-label="{{ config('hopital.name') }} – accueil">
    <img src="{{ asset(config('hopital.logo')) }}" alt="" width="48" height="48">
    <span class="logo__text">
        <span class="logo__small">{{ config('hopital.baseline') }}</span>
        <span class="logo__name">{{ config('hopital.short_name') }}</span>
    </span>
</a>
