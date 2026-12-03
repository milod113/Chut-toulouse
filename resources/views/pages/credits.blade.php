@extends('layouts.app')
@section('title', __('Crédits photos'))

@section('content')
<x-page-header :title="__('Crédits photos')" :subtitle="__('Les photos des cartes sont des illustrations. Elles ont été recadrées.')" :breadcrumb="[__('Crédits photos') => null]" />

<div class="container sitemap">
    @foreach (config('credits.photos') as $photo)
        <section>
            <h2>{{ __($photo['card']) }}</h2>
            <ul>
                <li><a href="{{ $photo['source'] }}" rel="noopener">{{ $photo['title'] }}</a></li>
                <li>{{ __('Auteur') }} : <bdi>{{ $photo['author'] }}</bdi></li>
                <li>
                    {{ __('Licence') }} :
                    @if ($photo['licence_url'])
                        <a href="{{ $photo['licence_url'] }}" rel="license noopener">{{ $photo['licence'] }}</a>
                    @else
                        {{ $photo['licence'] }}
                    @endif
                </li>
            </ul>
        </section>
    @endforeach
</div>
@endsection
