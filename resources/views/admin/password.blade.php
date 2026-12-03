@extends('layouts.admin')
@section('title', 'Mon mot de passe')

@section('content')
<div class="admin-head"><h1>Mon mot de passe</h1></div>
<div class="admin-card">
    <form method="post" action="{{ route('admin.password.update') }}" class="admin-form">
        @csrf
        @method('PUT')
        <x-admin.field name="current_password" label="Mot de passe actuel" type="password" required autocomplete="current-password" />
        <x-admin.field name="password" label="Nouveau mot de passe (10 caractères minimum)" type="password" required autocomplete="new-password" />
        <x-admin.field name="password_confirmation" label="Confirmer le nouveau mot de passe" type="password" required autocomplete="new-password" />
        <button type="submit" class="btn btn--primary">Enregistrer</button>
    </form>
</div>
@endsection
