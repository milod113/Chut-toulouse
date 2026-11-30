<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Connexion · Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
</head>
<body class="login-page">
    <form method="post" action="{{ route('admin.login') }}" class="login-card">
        @csrf
        <img src="{{ asset(config('hopital.logo')) }}" alt="" width="56" height="56">
        <h1>Administration</h1>
        <p class="muted">{{ config('hopital.name') }}</p>

        <label class="field">
            <span>Adresse e-mail</span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<small class="field__error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span>Mot de passe</span>
            <input type="password" name="password" required>
        </label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Rester connecté</label>
        <button type="submit" class="btn btn--primary btn--block">Se connecter</button>
        <a href="{{ route('home') }}" class="back-link">← Retour au site</a>
    </form>
</body>
</html>
