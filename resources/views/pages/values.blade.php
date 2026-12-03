@extends('layouts.app')
@php($title = $page?->localized('title') ?: __('Nos valeurs'))
@section('title', $title)

@section('content')
<x-page-header :title="$title" :breadcrumb="[$title => null]" />

<div class="container values">
    <div class="values__main">
        @if ($page && ! $page->is_validated)
            <p class="draft-note">{{ __('Cette page est en cours de validation par l’établissement. Confirmez les informations auprès du standard.') }} <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></p>
        @endif

        @if ($page?->localized('summary'))
            <p class="values__vision" dir="auto">{{ $page->localized('summary') }}</p>
        @endif

        @if ($page)
            <div class="prose values__commitments" dir="auto">{!! $page->contentHtml() !!}</div>
        @endif

        @if ($values->isNotEmpty())
            <section aria-labelledby="titre-valeurs">
                <h2 class="values__heading" id="titre-valeurs">{{ __('Nos valeurs au quotidien') }}</h2>
                @foreach ($values as $value)
                    <article class="value">
                        <h3><x-icon :name="$value->icon" :size="34" /> <span dir="auto">{{ $value->localized('name') }}</span></h3>
                        <ul>
                            @foreach ($value->behaviourList() as $behaviour)
                                <li dir="auto">{{ $behaviour }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </section>
        @endif
    </div>

    <aside class="values__side">
        @include('partials.section-nav', ['current' => '/nos-valeurs'])
        <button type="button" class="btn btn--primary btn--block" data-print hidden>{{ __('Imprimer cette page') }}</button>
    </aside>
</div>
@endsection
