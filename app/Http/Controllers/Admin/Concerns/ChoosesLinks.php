<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Direction;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Validation\Rule;

/**
 * Un lien se choisit dans la liste des pages du site, ou se saisit à la main.
 */
trait ChoosesLinks
{
    /**
     * @return array<string, string> adresse => nom affiché dans la liste
     */
    private function destinations(): array
    {
        $destinations = [
            '/' => 'Accueil',
            '/services' => 'Liste des services',
            '/professionnels' => 'Annuaire des professionnels',
            '/etablissements' => 'Établissements',
            '/directions' => 'Directions',
            '/actualites' => 'Actualités',
            '/appels-d-offres' => 'Appels d’offres',
            '/concours' => 'Concours et recrutement',
            '/formations' => 'Formations et stages',
            '/agenda' => 'Agenda',
            '/a-propos' => 'Qui sommes-nous ?',
            '/nos-valeurs' => 'Nos valeurs',
            '/plan-d-acces' => 'Plan d’accès',
            '/guides-patients' => 'Guides pour les patients',
            '/contact' => 'Contact',
            '/plan-du-site' => 'Plan du site',
            '/admin' => 'Espace professionnels (connexion)',
        ];

        foreach (Page::whereNotIn('slug', Page::OWN_ADDRESS)->orderBy('title')->get(['title', 'slug']) as $page) {
            $destinations[$page->publicPath()] = "Page : {$page->title}";
        }

        foreach (Service::orderBy('name')->get(['name', 'slug']) as $service) {
            $destinations["/services/{$service->slug}"] = "Service : {$service->name}";
        }

        foreach (Direction::orderBy('name')->get(['name', 'slug']) as $direction) {
            $destinations["/directions/{$direction->slug}"] = $direction->name;
        }

        return $destinations;
    }

    /**
     * @return array<string, array<mixed>>
     */
    private function linkRules(): array
    {
        return [
            'link' => ['nullable', 'string', Rule::in(array_keys($this->destinations()))],
            'custom_url' => ['nullable', 'required_without:link', 'string', 'max:255', 'regex:#\A(https?://\S+|/(?!/)[^\s\\\\]*)\z#'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function linkMessages(): array
    {
        return [
            'custom_url.required_without' => 'Choisissez une page dans la liste ou saisissez une adresse.',
            'custom_url.regex' => 'L’adresse doit commencer par https://, http:// ou / (page du site).',
        ];
    }

    /**
     * Remplace les deux champs du formulaire par l’adresse retenue.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withChosenUrl(array $data): array
    {
        $data['url'] = ($data['link'] ?? null) ?: $data['custom_url'];
        unset($data['link'], $data['custom_url']);

        return $data;
    }
}
