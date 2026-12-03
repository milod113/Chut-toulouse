<li class="notice">
    <div class="notice__head">
        <h3 dir="auto">{{ $notice->localized('title') }}</h3>
        <span @class(['notice__state', 'notice__state--open' => $notice->isActive()])>{{ __($notice->state()) }}</span>
    </div>
    <p class="timeline__meta">
        @if ($showDirection ?? false)<a href="{{ route('directions.show', $notice->direction) }}">{{ $notice->direction->localized('name') }}</a>@endif
        @if ($notice->reference)<bdi>{{ __('Référence') }} : {{ $notice->reference }}</bdi>@endif
        @if ($notice->published_on)<span>{{ __('Publié le') }} {{ $notice->published_on->translatedFormat('d F Y') }}</span>@endif
    </p>
    @if ($notice->starts_on)
        <p class="notice__date">{{ $notice->starts_on->translatedFormat('d F Y') }}@if ($notice->ends_on && ! $notice->ends_on->isSameDay($notice->starts_on)) – {{ $notice->ends_on->translatedFormat('d F Y') }}@endif</p>
    @endif
    @if ($notice->deadline)
        <p class="notice__date">{{ __('Date limite') }} : {{ $notice->deadline->translatedFormat('d F Y') }}@if ($notice->deadline_time) <bdi dir="ltr">{{ $notice->deadline_time }}</bdi>@endif</p>
    @endif
    @if ($notice->positions)
        <p>{{ __('Nombre de postes') }} : {{ $notice->positions }}</p>
    @endif
    @if ($notice->localized('location'))
        <p>{{ __('Lieu') }} : {{ $notice->localized('location') }}</p>
    @endif
    @if ($notice->localized('description'))
        <details>
            <summary>{{ __('Voir les détails') }}</summary>
            <p class="notice__text" dir="auto">{{ $notice->localized('description') }}</p>
        </details>
    @endif
    @if ($notice->file)
        <a href="{{ asset('storage/'.$notice->file) }}" target="_blank" rel="noopener">{{ __('Télécharger le PDF') }}</a>
    @endif
    @if ($notice->result_file)
        <a href="{{ asset('storage/'.$notice->result_file) }}" target="_blank" rel="noopener">{{ __('Télécharger les résultats') }}</a>
    @endif
</li>
