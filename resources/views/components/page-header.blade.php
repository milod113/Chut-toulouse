@props(['title', 'subtitle' => null, 'breadcrumb' => []])
<section class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="{{ __('Fil d\'Ariane') }}">
            <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
            @foreach ($breadcrumb as $label => $url)
                <span aria-hidden="true">/</span>
                @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif
            @endforeach
        </nav>
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p class="page-header__subtitle">{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</section>
