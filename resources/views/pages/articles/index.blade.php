@extends('layouts.app')
@section('title', 'Actualités')

@section('content')
<x-page-header title="Actualités" :breadcrumb="['Actualités' => null]" />
<section class="section">
    <div class="container">
        <div class="news-grid">
            @foreach ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @endforeach
        </div>
        {{ $articles->links('partials.pagination') }}
    </div>
</section>
@endsection
