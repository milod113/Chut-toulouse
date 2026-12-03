<a href="{{ route('home') }}" class="logo" aria-label="{{ \App\Models\Setting::text('name') }}">
    <img src="{{ asset(config('hopital.logo')) }}" alt="" class="logo__img">
    <span class="logo__text">
        <span class="logo__small">{{ \App\Models\Setting::text('baseline') }}</span>
        <span class="logo__name">{{ \App\Models\Setting::text('short_name') }}</span>
    </span>
</a>
