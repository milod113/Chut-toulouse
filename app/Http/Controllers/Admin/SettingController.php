<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeCard;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:40'],
            'baseline' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'hero_line_1' => ['required', 'string', 'max:80'],
            'hero_line_2' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:40', 'regex:/\A\+?[0-9 ]+\z/'],
            'fax' => ['nullable', 'string', 'max:40', 'regex:/\A\+?[0-9 ]+\z/'],
            'email' => ['required', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'figures' => ['nullable', 'array', 'max:12'],
            'figures.*.value' => ['nullable', 'required_with:figures.*.label', 'string', 'max:20'],
            'figures.*.label' => ['nullable', 'required_with:figures.*.value', 'string', 'max:80'],
            'figures.*.label_ar' => ['nullable', 'string', 'max:80'],
            'social' => ['nullable', 'array'],
        ];

        foreach (Setting::BILINGUAL as $key) {
            $rules["{$key}_ar"] = ['nullable', 'string', 'max:255'];
        }

        foreach (Setting::SOCIAL as $network) {
            $rules["social.{$network}"] = ['nullable', 'url:http,https', 'max:255'];
        }

        $data = $request->validate($rules, [
            'phone.regex' => 'Le numéro ne doit contenir que des chiffres, des espaces et un « + » au début.',
            'fax.regex' => 'Le numéro ne doit contenir que des chiffres, des espaces et un « + » au début.',
            'figures.*.value.required_with' => 'Indiquez le chiffre qui accompagne ce libellé.',
            'figures.*.label.required_with' => 'Indiquez le libellé qui accompagne ce chiffre.',
        ], [
            'name' => 'Nom', 'short_name' => 'Nom court', 'baseline' => 'Type d’établissement', 'address' => 'Adresse',
            'hero_line_1' => 'Titre, première ligne', 'hero_line_2' => 'Titre, seconde ligne', 'phone' => 'Téléphone', 'email' => 'Adresse e-mail', 'logo' => 'Logo',
        ]);

        $data['figures'] = collect($data['figures'] ?? [])->filter(fn (array $figure): bool => filled($figure['value'] ?? null))->values()->all();
        $data['social'] = array_filter($data['social'] ?? []);
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            // Le logo est conservé tel quel pour garder sa transparence.
            $path = $request->file('logo')->store('settings', 'public');
            HomeCard::deleteUpload(Setting::find('logo')?->value);
            $data['logo'] = "storage/{$path}";
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Réglages enregistrés.');
    }
}
