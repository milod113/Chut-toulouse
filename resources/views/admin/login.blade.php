@extends('layouts.admin')
@section('title', 'Connexion')

@section('content')
<div class="login">
    <div class="login__view">
        <img class="login__photo" src="{{ asset('images/card-etablissement.jpg') }}" alt="">
        <p class="login__place">
            <span class="login__place-ar" lang="ar" dir="rtl">{{ config('hopital.name_ar') }}</span>
            <span>{{ config('hopital.name') }}</span>
        </p>
        <p class="login__credit">
            <a href="{{ route('credits') }}">Photo : Riad Salih, CC BY-SA 4.0</a>
        </p>
    </div>

    <div class="login__panel">
        <div class="login__box">
            <img class="login__logo" src="{{ asset(config('hopital.logo')) }}" alt="CHU de Tlemcen">
            <h1>Connexion</h1>
            <p class="login__intro">Espace réservé à l’administration, aux chefs de service et aux directions.</p>

            @if ($errors->any())
                <p class="login__error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form method="post" action="{{ route('admin.login.store') }}" class="admin-form">
                @csrf
                <label>
                    Adresse e-mail
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </label>
                <div class="login__field">
                    <label for="mot-de-passe">Mot de passe</label>
                    <div class="login__password">
                        <input type="password" id="mot-de-passe" name="password" required autocomplete="current-password">
                        <button type="button" aria-controls="mot-de-passe" aria-pressed="false" data-password-toggle hidden>Afficher</button>
                    </div>
                </div>
                <label class="admin-check"><input type="checkbox" name="remember" value="1"> Rester connecté</label>
                <button type="submit" class="btn btn--primary btn--block">Se connecter</button>
            </form>

            <p class="login__help">Mot de passe oublié ? Demandez à l’administrateur du site de le réinitialiser.</p>
            <a class="login__back" href="{{ route('home') }}">Retour au site</a>
        </div>
    </div>
</div>
@endsection
