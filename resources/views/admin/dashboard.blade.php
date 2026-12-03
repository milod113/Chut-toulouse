@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<div class="admin-head">
    <h1>Tableau de bord</h1>
    <p>Connecté : {{ auth()->user()->email }}</p>
</div>
<div class="list-grid">
    @foreach ($stats as $label => [$count, $route])
        <x-list-card :href="route($route.'.index')" :title="$label" :meta="$count.' élément(s)'">Gérer</x-list-card>
    @endforeach
</div>
@endsection
