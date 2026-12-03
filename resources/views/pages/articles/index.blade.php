@extends('layouts.app')
@section('title', __('Actualités'))

@section('content')
<x-page-header :title="__('Actualités')" :breadcrumb="[__('Actualités') => null]" />
<section class="section">
    <div class="container">
        @if ($articles->isEmpty())
            <p>{{ __('Aucune actualité publiée pour le moment.') }}</p>
        @endif
        <div class="news-grid">
            @foreach ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @endforeach
        </div>
        {{ $articles->links('partials.pagination') }}
    </div>
</section>
@endsection
