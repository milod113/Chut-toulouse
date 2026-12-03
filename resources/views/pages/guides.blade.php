@extends('layouts.app')
@section('title', __('Guides pour les patients'))

@section('content')
<x-page-header :title="__('Guides pour les patients')" :subtitle="__('Préparer un examen, suivre les consignes après une intervention, remplir un formulaire.')" :breadcrumb="[__('Guides pour les patients') => null]" />

<div class="container guides-page">
    <form method="get" action="{{ route('guides') }}" class="guides-filter" role="search">
        <label>{{ __('Mot recherché') }}<input type="search" name="q" value="{{ $q }}"></label>
        <label>{{ __('Service') }}
            <select name="service">
                <option value="">{{ __('Tous') }}</option>
                @foreach ($services as $option)
                    <option value="{{ $option->slug }}" @selected($service === $option->slug)>{{ $option->localized('name') }}</option>
                @endforeach
            </select>
        </label>
        <label>{{ __('Type') }}
            <select name="type">
                <option value="">{{ __('Tous') }}</option>
                @foreach (\App\Models\PatientGuide::TYPES as $option)
                    <option value="{{ $option }}" @selected($type === $option)>{{ __($option) }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn btn--primary">{{ __('Rechercher') }}</button>
    </form>

    @if ($q !== '' || $service !== '' || $type !== '')
        <p class="guides-page__status">{{ __(':count guide(s)', ['count' => $guides->count()]) }} <a href="{{ route('guides') }}">{{ __('Voir tous les guides') }}</a></p>
    @endif

    @forelse ($groups as $group)
        @php($owner = $group->first()->service)
        <section class="guides-page__group">
            <h2>
                @if ($owner)
                    <a href="{{ route('services.show', $owner) }}">{{ $owner->localized('name') }}</a>
                @else
                    {{ __('Pour tous les patients') }}
                @endif
            </h2>
            @include('partials.guide-list', ['guides' => $group])
        </section>
    @empty
        <p class="guides-page__empty">{{ $q === '' && $service === '' && $type === '' ? __('Aucun guide n’est publié pour le moment. Demandez au service qui vous suit.') : __('Aucun guide ne correspond à votre recherche.') }}</p>
    @endforelse

    <p class="guides-page__note">{{ __('Ces fiches ne remplacent pas les consignes de votre médecin.') }}</p>
</div>
@endsection
