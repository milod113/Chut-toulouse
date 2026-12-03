@extends('layouts.app')
@section('title', __('Nos directions'))

@section('content')
<x-page-header :title="__('Nos directions')" :subtitle="__('L’organisation administrative de l’hôpital.')" :breadcrumb="[__('Nos directions') => null]" />

<section class="section">
    <div class="container">
        <div class="list-grid">
            @forelse ($directions as $direction)
                <x-list-card :href="route('directions.show', $direction)" :title="$direction->localized('name')" />
            @empty
                <p>{{ __('Aucun résultat.') }}</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
