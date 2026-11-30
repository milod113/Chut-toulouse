@extends('layouts.app')
@section('title', $service->name)

@section('content')
<x-page-header :title="$service->name" :subtitle="$service->category" :breadcrumb="['Services' => route('services.index'), $service->name => null]" />

<section class="section">
    <div class="container two-cols">
        <div class="prose">
            <h2>Présentation</h2>
            <p>{{ $service->description }}</p>

            @if ($service->practitioners->isNotEmpty())
                <h2>Équipe médicale</h2>
                <ul class="people">
                    @foreach ($service->practitioners as $p)
                        <li><strong>{{ $p->full_name }}</strong><span>{{ $p->specialty }}</span></li>
                    @endforeach
                </ul>
            @endif
        </div>
        <aside class="info-box">
            <p class="info-box__title">Informations pratiques</p>
            @if ($service->establishment)
                <p><x-icon name="map" :size="20" /> <a href="{{ route('establishments.show', $service->establishment) }}">{{ $service->establishment->name }}</a><br><small>{{ $service->establishment->address }}</small></p>
            @endif
            @if ($service->phone)
                <p><x-icon name="phone" :size="20" /> {{ $service->phone }}</p>
            @endif
            <a href="{{ route('placeholder') }}" class="btn btn--primary btn--block">Prendre rendez-vous</a>
        </aside>
    </div>
</section>
@endsection
