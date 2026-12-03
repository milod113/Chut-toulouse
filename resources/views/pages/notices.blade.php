@extends('layouts.app')
@php([$heading, , $subtitle] = \App\Models\Notice::KINDS[$kind])
@section('title', __($heading))

@section('content')
<x-page-header :title="__($heading)" :subtitle="__($subtitle)" :breadcrumb="[__($heading) => null]" />

<div class="container narrow notices">
    @if (in_array($kind, ['tender', 'competition'], true))
        <p class="notices__legal">{{ __('Cette page informe le public. Elle ne remplace pas les publications officielles obligatoires, qui font foi.') }}</p>
    @endif

    <h2>{{ $kind === 'event' ? __('À venir') : __('En cours') }}</h2>
    <ul>
        @forelse ($active as $notice)
            @include('partials.notice', ['notice' => $notice, 'showDirection' => true])
        @empty
            <li class="notice">{{ __('Rien à afficher pour le moment.') }}</li>
        @endforelse
    </ul>

    @if ($past->isNotEmpty())
        <h2>{{ __('Archives') }}</h2>
        <ul>
            @foreach ($past as $notice)
                @include('partials.notice', ['notice' => $notice, 'showDirection' => true])
            @endforeach
        </ul>
    @endif
</div>
@endsection
