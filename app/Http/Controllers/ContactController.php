<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact', ['services' => Service::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Champ invisible : seul un robot le remplit. On répond comme si tout allait bien.
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('sent', true);
        }

        $data = $request->validate([
            'type' => ['required', Rule::in(ContactMessage::TYPES)],
            'service_id' => ['nullable', 'exists:services,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:190'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:30', 'regex:/\A\+?[0-9 .\-]{6,}\z/'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
        ], [
            'required' => __('Ce champ est obligatoire.'),
            'required_without' => __('Indiquez une adresse e-mail ou un numéro de téléphone.'),
            'email' => __('Cette adresse e-mail n’est pas valide.'),
            'phone.regex' => __('Ce numéro de téléphone n’est pas valide.'),
            'message.min' => __('Votre message est trop court.'),
            'max' => __('Ce texte est trop long.'),
            'in' => __('Ce choix n’est pas valide.'),
            'exists' => __('Ce choix n’est pas valide.'),
            'accepted' => __('Votre accord est nécessaire pour envoyer le message.'),
        ]);

        unset($data['consent']);
        $message = ContactMessage::create([...$data, 'locale' => app()->getLocale()]);

        return redirect()->route('contact')->with('sent', $message->reference);
    }
}
