@extends('layouts.app')
@section('title', __('Services médicaux'))

@php
    $groupTitle = fn ($group, string $category): string => $category === '' ? __('Autres services') : ($group->first()->localized('category') ?: $category);
    $anchor = fn (string $category): string => 'pole-'.(\Illuminate\Support\Str::slug($category) ?: 'autres');
    $filtered = $q !== '' || $category;
@endphp

@section('content')
<x-page-header :title="__('Services médicaux')" :subtitle="__('Trouvez un service, son emplacement et son numéro.')" :breadcrumb="[__('Services') => null]">
    <x-search-form :action="route('services.index')" :value="$q" :placeholder="__('Cardiologie, pédiatrie, urgences...')" />
</x-page-header>

<div @class(['container', 'directory', 'directory--filtered' => $filtered || $services->isEmpty()])>
    @if ($filtered)
        <p class="directory__status">
            {{ __(':count service(s)', ['count' => $services->count()]) }}
            @if ($q !== '')
                {{ __('pour « :q »', ['q' => $q]) }}
            @endif
            <a href="{{ route('services.index') }}">{{ __('Voir tous les services') }}</a>
        </p>
    @endif

    @if ($services->isEmpty())
        <p class="directory__empty">{{ __('Aucun service ne correspond à votre recherche.') }}</p>
    @else
        @unless ($filtered)
            <nav class="directory__index" aria-label="{{ __('Pôles') }}">
                <p class="directory__index-title">{{ __('Pôles') }}</p>
                <ul>
                    @foreach ($groups as $category => $group)
                        <li><a href="#{{ $anchor($category) }}"><span>{{ $groupTitle($group, $category) }}</span> <span class="directory__count">{{ $group->count() }}</span></a></li>
                    @endforeach
                </ul>
            </nav>
        @endunless

        <div class="directory__groups">
            @foreach ($groups as $category => $group)
                <section class="directory__group" id="{{ $anchor($category) }}">
                    <h2>{{ $groupTitle($group, $category) }}</h2>
                    <ul class="directory__list">
                        @foreach ($group as $service)
                            @php
                                $phone = $service->phone;
                                $intro = \Illuminate\Support\Str::limit((string) $service->localized('description'), 150);
                            @endphp
                            <li class="directory__item">
                                @if ($service->banner)
                                    <img class="directory__photo" src="{{ $service->bannerUrl() }}" alt="" loading="lazy">
                                @else
                                    <span class="directory__photo directory__photo--empty" aria-hidden="true">{{ mb_strtoupper(mb_substr($service->localized('name'), 0, 1)) }}</span>
                                @endif
                                <div class="directory__main">
                                    <h3><a href="{{ route('services.show', $service) }}" dir="auto">{{ $service->localized('name') }}</a></h3>
                                    @if ($intro !== '')
                                        <p dir="auto">{{ $intro }}</p>
                                    @endif
                                </div>
                                <dl class="directory__facts">
                                    @if ($service->localized('location'))
                                        <div><dt><x-icon name="map" :size="16" /><span class="visually-hidden">{{ __('Adresse') }}</span></dt><dd dir="auto">{{ $service->localized('location') }}</dd></div>
                                    @endif
                                    @if ($phone)
                                        <div><dt><x-icon name="phone" :size="16" /><span class="visually-hidden">{{ __('Téléphone') }}</span></dt><dd><bdi dir="ltr">{{ $phone }}</bdi></dd></div>
                                    @endif
                                    @if ($service->chief)
                                        <div><dt><x-icon name="users" :size="16" /><span class="visually-hidden">{{ __('Chef de service') }}</span></dt><dd>{{ $service->chief->full_name }}</dd></div>
                                    @endif
                                </dl>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection
