{{-- Le plan du site avec ses repères numérotés. Attend $points (MapPoint::numbered()). --}}
<div class="site-plan__canvas" dir="ltr">
    <img src="{{ asset(config('hopital.site_plan')) }}" alt="{{ __('Plan du site hospitalier') }}">
    @foreach ($points->filter->isPlaced() as $point)
        <span class="site-plan__pin site-plan__pin--{{ $point->kind }}" style="left: {{ $point->x }}%; top: {{ $point->y }}%" title="{{ $point->number }}. {{ $point->localized('name') }}" aria-hidden="true">{{ $point->number }}</span>
    @endforeach
</div>
