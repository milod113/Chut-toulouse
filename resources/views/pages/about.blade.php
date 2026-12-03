@extends('layouts.app')
@section('title', __('Qui sommes-nous ?'))

@section('content')
<x-page-header :title="__('Qui sommes-nous ?')" :subtitle="__(config('hopital.name'))" :breadcrumb="[__('Qui sommes-nous ?') => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            @unless (app()->isLocale('ar'))
                <p lang="ar" dir="rtl" class="lead">{{ config('hopital.name_ar') }}</p>
            @endunless
            <p>{{ __('Fondé en 1986, le Centre hospitalo-universitaire Dr Tidjani Damerdji de Tlemcen est établi sur un site de 13 hectares, dans un quartier résidentiel de la ville.') }}</p>
            <p>{{ __('Il réunit 44 services spécialisés et laboratoires, dispose de 646 lits et couvre une population d’environ 1,5 million d’habitants.') }}</p>
            <h2>{{ __('Chiffres clés') }}</h2>
            @include('partials.figures')
        </div>
        <aside class="info-box" id="contact">
            <p class="info-box__title">{{ __('Nous contacter') }}</p>
            <p><x-icon name="map" :size="20" /> {{ __(config('hopital.address')) }}</p>
            <p><x-icon name="phone" :size="20" /> <span>{{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi><br>{{ __('Fax') }} : <bdi dir="ltr">{{ config('hopital.fax') }}</bdi></span></p>
            <p><x-icon name="document" :size="20" /> <a href="mailto:{{ config('hopital.email') }}">{{ config('hopital.email') }}</a></p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--block">{{ __('Écrire un message') }}</a>
        </aside>
    </div>
</section>
@endsection
