@extends('layouts.app')
@section('title', 'Page en construction')

@section('content')
<x-page-header title="Page en construction" subtitle="Cette rubrique sera bientôt disponible." :breadcrumb="['En construction' => null]" />
<section class="section">
    <div class="container">
        <a href="{{ route('home') }}" class="btn btn--primary">Retour à l’accueil</a>
    </div>
</section>
@endsection
