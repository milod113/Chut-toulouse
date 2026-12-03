@extends('layouts.app')
@section('title', $page->localized('title'))
@if ($page->summary)
    @section('description', $page->localized('summary'))
@endif

@section('content')
<x-page-header :title="$page->localized('title')" :subtitle="$page->localized('summary')" :breadcrumb="[$page->localized('title') => null]" />

<div class="container info-page">
    @if ($numbers = $page->callNumbers())
        <ul @class(['calls', 'calls--urgent' => $page->slug === 'urgences']) aria-label="{{ __('Numéros à appeler') }}">
            @foreach ($numbers as $number)
                <li>
                    <a href="tel:{{ $number['dial'] }}">
                        <span class="calls__label">{{ $number['label'] }}</span>
                        <span class="calls__number" dir="ltr">{{ $number['number'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="info-page__body">
        <article class="prose info-page__text">
            @unless ($page->is_validated)
                <p class="draft-note">{{ __('Cette page est en cours de validation par l’établissement. Confirmez les informations auprès du standard.') }} <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></p>
            @endunless
            <div dir="auto">{!! $page->contentHtml() !!}</div>
        </article>

        @if ($otherPages->isNotEmpty())
            <nav class="info-page__nav" aria-label="{{ __('Dans la même rubrique') }}">
                <h2>{{ __('Dans la même rubrique') }}</h2>
                <ul>
                    @foreach ($otherPages as $other)
                        <li><a href="{{ route('pages.show', $other) }}">{{ $other->localized('title') }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
</div>
@endsection
