@extends('admin.layout')
@section('title', 'Mon profil')
@section('heading', 'Mon profil')

@section('content')
<form method="post" action="{{ route('admin.profile') }}" class="panel form">
    @csrf @method('put')
    <label class="field">
        <span>Nom</span>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')<small class="field__error">{{ $message }}</small>@enderror
    </label>
    <label class="field">
        <span>Adresse e-mail</span>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')<small class="field__error">{{ $message }}</small>@enderror
    </label>
    <hr>
    <p class="muted">Pour changer de mot de passe, remplissez les trois champs ci-dessous.</p>
    <label class="field">
        <span>Mot de passe actuel</span>
        <input type="password" name="current_password" autocomplete="current-password">
        @error('current_password')<small class="field__error">{{ $message }}</small>@enderror
    </label>
    <label class="field">
        <span>Nouveau mot de passe (8 caractères minimum)</span>
        <input type="password" name="password" autocomplete="new-password">
        @error('password')<small class="field__error">{{ $message }}</small>@enderror
    </label>
    <label class="field">
        <span>Confirmer le nouveau mot de passe</span>
        <input type="password" name="password_confirmation" autocomplete="new-password">
    </label>
    <div class="form__actions"><button type="submit" class="btn btn--primary">Enregistrer</button></div>
</form>
@endsection
