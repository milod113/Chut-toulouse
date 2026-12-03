<footer class="site-footer">
    <div class="container site-footer__top">
        <div class="site-footer__brand">
            <a href="{{ route('home') }}" class="logo logo--light">
                <img src="{{ asset(config('hopital.logo')) }}" alt="" class="logo__img">
                <span class="logo__text">
                    <span class="logo__small">{{ __(config('hopital.baseline')) }}</span>
                    <span class="logo__name">{{ __(config('hopital.short_name')) }}</span>
                </span>
            </a>
            <address>
                {{ __(config('hopital.address')) }}<br>
                {{ __('Standard') }} : <a dir="ltr" href="tel:{{ preg_replace('/\s+/', '', config('hopital.phone')) }}">{{ config('hopital.phone') }}</a><br>
                <a href="mailto:{{ config('hopital.email') }}">{{ config('hopital.email') }}</a>
            </address>
            <ul class="social">
                @foreach (config('hopital.social') as $label => $url)
                    <li><a href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        @foreach (array_slice(config('hopital.menu'), 0, 3, true) as $section => $columns)
            <div class="site-footer__col">
                <p class="site-footer__heading">{{ __($section) }}</p>
                <ul>
                    @foreach ($columns as $links)
                        @foreach ($links as $label => $url)
                            <li><a href="{{ $url }}">{{ __($label) }}</a></li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <span>© {{ date('Y') }} {{ __(config('hopital.name')) }}</span>
            <ul>
                <li><a href="{{ route('pages.show', 'mentions-legales') }}">{{ __('Mentions légales') }}</a></li>
                <li><a href="{{ route('pages.show', 'donnees-personnelles') }}">{{ __('Données personnelles') }}</a></li>
                <li><a href="{{ route('pages.show', 'accessibilite') }}">{{ __('Accessibilité') }}</a></li>
                <li><a href="{{ route('credits') }}">{{ __('Crédits photos') }}</a></li>
                <li><a href="{{ route('sitemap') }}">{{ __('Plan du site') }}</a></li>
            </ul>
        </div>
    </div>
</footer>
