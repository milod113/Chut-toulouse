@extends('layouts.app')
@section('title', $service->localized('name'))

@section('content')
<x-page-header :title="$service->localized('name')" :subtitle="$service->localized('category')" :breadcrumb="[__('Services') => route('services.index'), $service->localized('name') => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            <h2>{{ __('Présentation') }}</h2>
            <p>{{ $service->localized('description') }}</p>

            @if ($service->practitioners->isNotEmpty())
                <h2>{{ __('Équipe médicale') }}</h2>
                <ul class="people">
                    @foreach ($service->practitioners as $p)
                        <li><strong>{{ $p->full_name }}</strong><span>{{ __((string) $p->specialty) }}</span></li>
                    @endforeach
                </ul>
            @endif
        </div>
        <aside class="info-box">
            <p class="info-box__title">{{ __('Informations pratiques') }}</p>
            @if ($service->establishment)
                <p><x-icon name="map" :size="20" /> <a href="{{ route('establishments.show', $service->establishment) }}">{{ $service->establishment->localized('name') }}</a><br><small>{{ $service->establishment->localized('address') }}</small></p>
            @endif
            @if ($service->phone)
                <p><x-icon name="phone" :size="20" /> <bdi dir="ltr">{{ $service->phone }}</bdi></p>
            @endif
            <a href="{{ route('pages.show', 'prendre-rendez-vous') }}" class="btn btn--primary btn--block">{{ __('Prendre rendez-vous') }}</a>
        </aside>
    </div>
</section>
@endsection
