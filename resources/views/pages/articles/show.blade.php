@extends('layouts.app')
@section('title', $article->title)

@section('content')
<x-page-header :title="$article->title" :subtitle="$article->category . ' · ' . $article->published_at?->translatedFormat('d F Y')" :breadcrumb="['Actualités' => route('articles.index'), $article->title => null]" />
<section class="section">
    <div class="container narrow prose">
        @if ($article->image)<img class="prose__cover" src="{{ asset($article->image) }}" alt="">@endif
        <p class="lead">{{ $article->excerpt }}</p>
        {!! $article->body !!}
    </div>
</section>
@endsection
