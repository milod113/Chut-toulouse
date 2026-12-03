@extends('layouts.app')
@section('title', $article->localized('title'))

@section('content')
<x-page-header :title="$article->localized('title')" :subtitle="$article->localized('category') . ' · ' . $article->published_at?->translatedFormat('d F Y')" :breadcrumb="[__('Actualités') => route('articles.index'), $article->localized('title') => null]" />
<section class="section">
    <div class="container narrow prose">
        <img class="prose__cover" src="{{ asset($article->image) }}" alt="">
        <p class="lead" dir="auto">{{ $article->localized('excerpt') }}</p>
        <div dir="auto">{!! $article->localized('body') !!}</div>
    </div>
</section>
@endsection
