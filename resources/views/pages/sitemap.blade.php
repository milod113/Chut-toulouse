@extends('layouts.app')
@section('title', __('Plan du site'))

@section('content')
<x-page-header :title="__('Plan du site')" :breadcrumb="[__('Plan du site') => null]" />

<div class="container sitemap">
    <section>
        <h2>{{ __('L’hôpital') }}</h2>
        <ul>
            <li><a href="{{ route('home') }}">{{ __('Accueil') }}</a></li>
            <li><a href="{{ route('about') }}">{{ __('Qui sommes-nous ?') }}</a></li>
            <li><a href="{{ route('values') }}">{{ __('Nos valeurs') }}</a></li>
            <li><a href="{{ route('directions.index') }}">{{ __('Nos directions') }}</a></li>
            <li><a href="{{ route('tenders.index') }}">{{ __('Appels d’offres') }}</a></li>
            <li><a href="{{ route('competitions.index') }}">{{ __('Concours et recrutement') }}</a></li>
            <li><a href="{{ route('trainings.index') }}">{{ __('Formations et stages') }}</a></li>
            <li><a href="{{ route('events.index') }}">{{ __('Agenda') }}</a></li>
            <li><a href="{{ route('services.index') }}">{{ __('Services médicaux') }}</a></li>
            <li><a href="{{ route('practitioners') }}">{{ __('Professionnels de santé') }}</a></li>
            <li><a href="{{ route('establishments.index') }}">{{ __('Établissements') }}</a></li>
            <li><a href="{{ route('guides') }}">{{ __('Guides pour les patients') }}</a></li>
            <li><a href="{{ route('access') }}">{{ __('Plan d’accès') }}</a></li>
            <li><a href="{{ route('articles.index') }}">{{ __('Actualités') }}</a></li>
            <li><a href="{{ route('contact') }}">{{ __('Nous contacter') }}</a></li>
            <li><a href="{{ route('search') }}">{{ __('Recherche') }}</a></li>
        </ul>
    </section>
    @foreach ($sections as $section => $pages)
        <section>
            <h2>{{ __($section) }}</h2>
            <ul>
                @foreach ($pages as $page)
                    <li><a href="{{ route('pages.show', $page) }}">{{ $page->localized('title') }}</a></li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
@endsection
