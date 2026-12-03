@extends('layouts.app')
@section('title', __('Crédits photos'))

@section('content')
<x-page-header :title="__('Crédits photos')" :subtitle="__('Les photos des cartes sont des illustrations. Elles ont été recadrées.')" :breadcrumb="[__('Crédits photos') => null]" />

<div class="container sitemap">
    @foreach ($cards as $card)
        <section>
            <h2>{{ $card->translated('title') }}</h2>
            <ul>
                @if ($card->credit_source)
                    <li><a href="{{ $card->credit_source }}" rel="noopener">{{ $card->credit_title ?: $card->credit_source }}</a></li>
                @elseif ($card->credit_title)
                    <li>{{ $card->credit_title }}</li>
                @endif
                <li>{{ __('Auteur') }} : <bdi>{{ $card->credit_author }}</bdi></li>
                @if ($card->credit_licence)
                    <li>
                        {{ __('Licence') }} :
                        @if ($card->credit_licence_url)
                            <a href="{{ $card->credit_licence_url }}" rel="license noopener">{{ $card->credit_licence }}</a>
                        @else
                            {{ $card->credit_licence }}
                        @endif
                    </li>
                @endif
            </ul>
        </section>
    @endforeach
</div>
@endsection
