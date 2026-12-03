@extends('layouts.app')
@section('title', __('Nous contacter'))

@section('content')
<x-page-header :title="__('Nous contacter')" :subtitle="__('Une question, une réclamation ou une suggestion : écrivez-nous.')" :breadcrumb="[__('Nous contacter') => null]" />

<div class="container contact">
    <div>
        @if (session('sent'))
            <div class="contact__sent" role="status">
                <h2>{{ __('Votre message a été envoyé.') }}</h2>
                @if (is_string(session('sent')))
                    <p>{{ __('Notez votre numéro de référence :') }} <strong dir="ltr">{{ session('sent') }}</strong></p>
                @endif
                <a href="{{ route('contact') }}">{{ __('Écrire un autre message') }}</a>
            </div>
        @else
            <p class="contact__urgent">{{ __('N’utilisez pas ce formulaire pour une urgence.') }} <a href="{{ route('pages.show', 'urgences') }}">{{ __('Voir les numéros d’urgence') }}</a></p>

            <form method="post" action="{{ route('contact.store') }}" class="contact__form">
                @csrf
                <x-contact-field name="type" :label="__('Nature de votre message')" type="select" required>
                    @foreach (\App\Models\ContactMessage::TYPES as $type)
                        <option value="{{ $type }}" @selected(old('type') === $type)>{{ __($type) }}</option>
                    @endforeach
                </x-contact-field>
                <x-contact-field name="service_id" :label="__('Service concerné')" type="select">
                    <option value="">—</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->localized('name') }}</option>
                    @endforeach
                </x-contact-field>
                <x-contact-field name="name" :label="__('Nom et prénom')" required maxlength="120" autocomplete="name" />
                <fieldset class="contact__reply">
                    <legend>{{ __('Pour vous répondre, indiquez au moins l’un des deux') }}</legend>
                    <x-contact-field name="email" :label="__('Adresse e-mail')" type="email" maxlength="190" autocomplete="email" dir="ltr" />
                    <x-contact-field name="phone" :label="__('Téléphone')" type="tel" maxlength="30" autocomplete="tel" dir="ltr" />
                </fieldset>
                <x-contact-field name="subject" :label="__('Objet')" required maxlength="150" />
                <x-contact-field name="message" :label="__('Votre message')" type="textarea" required maxlength="3000" />
                <p class="contact__hint">{{ __('N’indiquez pas de détails médicaux qui ne sont pas nécessaires à votre demande.') }}</p>

                <div class="contact__trap" aria-hidden="true">
                    <label>Site web <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="field">
                    <label class="contact__consent">
                        <input type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                        <span>{{ __('J’accepte que ces informations soient utilisées pour traiter ma demande.') }} <a href="{{ route('pages.show', 'donnees-personnelles') }}">{{ __('Données personnelles') }}</a></span>
                    </label>
                    @error('consent')<p class="field__error" role="alert">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn btn--primary">{{ __('Envoyer le message') }}</button>
            </form>
        @endif
    </div>

    <aside class="info-box">
        <p class="info-box__title">{{ __('Autres moyens de nous joindre') }}</p>
        <p><x-icon name="phone" :size="20" /> <span>{{ __('Standard') }} : <bdi dir="ltr">{{ config('hopital.phone') }}</bdi></span></p>
        <p><x-icon name="mail" :size="20" /> <a href="mailto:{{ config('hopital.email') }}">{{ config('hopital.email') }}</a></p>
        <p><x-icon name="map" :size="20" /> {{ \App\Models\Setting::text('address') }}</p>
    </aside>
</div>
@endsection
