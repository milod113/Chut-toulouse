@extends('layouts.app')
@section('title', __('Page en construction'))

@section('content')
<x-page-header :title="__('Page en construction')" :subtitle="__('Cette rubrique sera bientôt disponible.')" :breadcrumb="[__('En construction') => null]" />
<section class="section">
    <div class="container">
        <a href="{{ route('home') }}" class="btn btn--primary">{{ __('Retour à l’accueil') }}</a>
    </div>
</section>
@endsection
