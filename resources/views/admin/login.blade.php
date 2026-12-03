@extends('layouts.admin')
@section('title', 'Connexion')

@section('content')
<div class="admin-card admin-login">
    <h1>Administration</h1>
    <p>{{ config('hopital.name') }}</p>
    <form method="post" action="{{ route('admin.login.store') }}" class="admin-form">
        @csrf
        <x-admin.field name="email" label="Adresse e-mail" type="email" required autofocus autocomplete="username" />
        <x-admin.field name="password" label="Mot de passe" type="password" required autocomplete="current-password" />
        <label class="admin-check"><input type="checkbox" name="remember" value="1"> Rester connecté</label>
        <button type="submit" class="btn btn--primary">Se connecter</button>
    </form>
</div>
@endsection
