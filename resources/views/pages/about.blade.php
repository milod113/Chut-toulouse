@extends('layouts.app')
@php($title = $page?->localized('title') ?: __('Qui sommes-nous ?'))
@section('title', $title)

@section('content')
<x-page-header :title="$title" :subtitle="$page?->localized('summary') ?: \App\Models\Setting::text('name')" :breadcrumb="[$title => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            @unless (app()->isLocale('ar'))
                <p lang="ar" dir="rtl" class="lead">{{ config('hopital.name_ar') }}</p>
            @endunless
            @if ($page)
                @unless ($page->is_validated)
                    <p class="draft-note">{{ __('Cette page est en cours de validation par l’établissement. Confirmez les informations auprès du standard.') }} <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></p>
                @endunless
                <div dir="auto">{!! $page->contentHtml() !!}</div>
            @endif
            @if (config('hopital.figures'))
                <h2>{{ __('Chiffres clés') }}</h2>
                @include('partials.figures')
            @endif
        </div>
        <aside class="info-box" id="contact">
            <p class="info-box__title">{{ __('Nous contacter') }}</p>
            <p><x-icon name="map" :size="20" /> {{ \App\Models\Setting::text('address') }}</p>
            <p><x-icon name="phone" :size="20" /> <span>{{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi>@if (config('hopital.fax'))<br>{{ __('Fax') }} : <bdi dir="ltr">{{ config('hopital.fax') }}</bdi>@endif</span></p>
            <p><x-icon name="document" :size="20" /> <a href="mailto:{{ config('hopital.email') }}">{{ config('hopital.email') }}</a></p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--block">{{ __('Écrire un message') }}</a>
        </aside>
    </div>
</section>
@endsection
