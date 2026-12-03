@extends('layouts.app')
@section('title', $service->localized('name'))

@php
    $staff = $service->practitioners;
    $chief = $staff->firstWhere('id', $service->chief_id);
    $unassigned = $staff->whereNull('unit_id')->where('id', '!=', $chief?->id);
    $sections = array_filter([
        'presentation' => __('Présentation'),
        'unites' => $service->units->isNotEmpty() ? __('Unités') : null,
        'equipe' => $unassigned->isNotEmpty() ? __('Équipe du service') : null,
        'actes' => $service->acts->isNotEmpty() ? __('Actes') : null,
        'travaux' => $service->works->isNotEmpty() ? __('Travaux') : null,
        'publications' => $service->publications->isNotEmpty() ? __('Publications') : null,
    ]);
@endphp

@section('content')
<x-page-header :title="$service->localized('name')" :subtitle="$service->localized('category')" :breadcrumb="[__('Services') => route('services.index'), $service->localized('name') => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose service">
            @if (count($sections) > 1)
                <nav class="service__nav" aria-label="{{ __('Sur cette page') }}">
                    @foreach ($sections as $anchor => $label)
                        <a href="#{{ $anchor }}">{{ $label }}</a>
                    @endforeach
                </nav>
            @endif

            <h2 id="presentation">{{ __('Présentation') }}</h2>
            <p class="service__text" dir="auto">{{ $service->localized('description') }}</p>
            @if ($service->localized('missions'))
                <h3>{{ __('Missions') }}</h3>
                <p class="service__text" dir="auto">{{ $service->localized('missions') }}</p>
            @endif
            @if ($chief)
                <h3>{{ __('Chef de service') }}</h3>
                <ul class="staff">@include('partials.person', ['person' => $chief])</ul>
            @endif

            @if ($service->units->isNotEmpty())
                <h2 id="unites">{{ __('Unités') }}</h2>
                @foreach ($service->units as $unit)
                    <div class="service__item">
                        <h3 dir="auto">{{ $unit->localized('name') }}</h3>
                        @if ($unit->localized('description'))
                            <p class="service__text" dir="auto">{{ $unit->localized('description') }}</p>
                        @endif
                        @if ($unit->chief?->is_visible)
                            <p>{{ __('Chef d’unité') }} : <strong>{{ $unit->chief->full_name }}</strong></p>
                        @endif
                        @if ($unit->phone)
                            <p>{{ __('Téléphone') }} : <bdi dir="ltr">{{ $unit->phone }}</bdi></p>
                        @endif
                        @if (($members = $staff->where('unit_id', $unit->id))->isNotEmpty())
                            <ul class="staff">
                                @foreach ($members as $person)
                                    @include('partials.person', ['person' => $person])
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            @endif

            @if ($unassigned->isNotEmpty())
                <h2 id="equipe">{{ __('Équipe du service') }}</h2>
                <ul class="staff">
                    @foreach ($unassigned as $person)
                        @include('partials.person', ['person' => $person])
                    @endforeach
                </ul>
            @endif

            @if ($service->acts->isNotEmpty())
                <h2 id="actes">{{ __('Actes') }}</h2>
                @foreach ($service->acts as $act)
                    <div class="service__item">
                        <h3 dir="auto">{{ $act->localized('name') }}</h3>
                        @if ($act->unit)
                            <p class="service__meta">{{ $act->unit->localized('name') }}</p>
                        @endif
                        @if ($act->localized('description'))
                            <p class="service__text" dir="auto">{{ $act->localized('description') }}</p>
                        @endif
                        @if ($act->localized('preparation'))
                            <details>
                                <summary>{{ __('Préparation du patient') }}</summary>
                                <p class="service__text" dir="auto">{{ $act->localized('preparation') }}</p>
                            </details>
                        @endif
                    </div>
                @endforeach
            @endif

            @if ($service->works->isNotEmpty())
                <h2 id="travaux">{{ __('Travaux') }}</h2>
                @foreach ($service->works as $work)
                    <div class="service__item">
                        <h3 dir="auto">{{ $work->localized('title') }}</h3>
                        <p class="service__meta">{{ collect([__($work->type), __($work->status), $work->year])->filter()->implode(app()->isLocale('ar') ? '، ' : ', ') }}</p>
                        @if ($work->localized('description'))
                            <p class="service__text" dir="auto">{{ $work->localized('description') }}</p>
                        @endif
                    </div>
                @endforeach
            @endif

            @if ($service->publications->isNotEmpty())
                <h2 id="publications">{{ __('Publications') }}</h2>
                @foreach ($service->publications as $publication)
                    <div class="service__item" dir="auto">
                        <h3>{{ $publication->title }}</h3>
                        <p>{{ $publication->authors }}</p>
                        <p class="service__meta">@if ($publication->journal){{ $publication->journal }}, @endif{{ $publication->year }}</p>
                        @if ($publication->url)
                            <a href="{{ $publication->url }}" rel="noopener" target="_blank">{{ __('Consulter la publication') }}</a>
                        @endif
                        @if ($publication->pdf)
                            <a href="{{ asset('storage/'.$publication->pdf) }}" target="_blank" rel="noopener">{{ __('Télécharger le PDF') }}</a>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
        <aside class="info-box">
            <p class="info-box__title">{{ __('Informations pratiques') }}</p>
            @if ($service->establishment)
                <p><x-icon name="map" :size="20" /> <span><a href="{{ route('establishments.show', $service->establishment) }}">{{ $service->establishment->localized('name') }}</a><br><small>{{ $service->localized('location') ?: $service->establishment->localized('address') }}</small></span></p>
            @elseif ($service->localized('location'))
                <p><x-icon name="map" :size="20" /> {{ $service->localized('location') }}</p>
            @endif
            @if ($service->phone)
                <p><x-icon name="phone" :size="20" /> <bdi dir="ltr">{{ $service->phone }}</bdi></p>
            @endif
            @if ($service->email)
                <p><x-icon name="mail" :size="20" /> <a href="mailto:{{ $service->email }}">{{ $service->email }}</a></p>
            @endif
            @if ($service->localized('consultation_hours'))
                <p><x-icon name="calendar" :size="20" /> <span>{{ __('Consultations') }} : {{ $service->localized('consultation_hours') }}</span></p>
            @endif
            @if ($service->beds)
                <p><x-icon name="users" :size="20" /> {{ __('Nombre de lits') }} : {{ $service->beds }}</p>
            @endif
            <a href="{{ route('pages.show', 'prendre-rendez-vous') }}" class="btn btn--primary btn--block">{{ __('Prendre rendez-vous') }}</a>
        </aside>
    </div>
</section>
@endsection
