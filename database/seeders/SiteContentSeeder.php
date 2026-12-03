<?php

namespace Database\Seeders;

use App\Models\HomeCard;
use App\Models\MenuItem;
use App\Models\QuickLink;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    /**
     * Menu de départ, textes arabes et crédits des photos des cartes. Ensuite tout se gère
     * dans l’administration : ce qui a déjà été saisi n’est jamais écrasé.
     */
    public function run(): void
    {
        $this->seedMenu();
        $this->completeCards();
        $this->completeQuickLinks();
    }

    private function seedMenu(): void
    {
        if (MenuItem::where('location', MenuItem::MAIN)->doesntExist()) {
            $position = 0;

            foreach ($this->menu() as $label => $columns) {
                $section = $this->item($label, MenuItem::MAIN, ++$position);

                foreach (array_keys($columns) as $columnPosition => $heading) {
                    $column = $this->item($heading, MenuItem::MAIN, $columnPosition + 1, $section);
                    $linkPosition = 0;

                    foreach ($columns[$heading] as $text => $url) {
                        $this->item($text, MenuItem::MAIN, ++$linkPosition, $column, $url);
                    }
                }
            }
        }

        if (MenuItem::where('location', MenuItem::TOP)->doesntExist()) {
            $position = 0;

            foreach (['Espace professionnels' => '/admin', 'Recrutement' => '/pages/recrutement', 'Nous contacter' => '/contact'] as $text => $url) {
                $this->item($text, MenuItem::TOP, ++$position, null, $url);
            }
        }
    }

    private function item(string $label, string $location, int $position, ?MenuItem $parent = null, ?string $url = null): MenuItem
    {
        return MenuItem::create([
            'parent_id' => $parent?->id,
            'location' => $location,
            'label' => $label,
            'label_ar' => $this->arabic($label),
            'url' => $url,
            'sort_order' => $position,
        ]);
    }

    private function completeCards(): void
    {
        foreach (HomeCard::all() as $card) {
            $card->title_ar ??= $this->arabic($card->title);

            if ($card->credit_author === null && isset($this->credits()[$card->image])) {
                $card->fill(array_combine(HomeCard::CREDITS, $this->credits()[$card->image]));
            }

            $card->save();
        }
    }

    private function completeQuickLinks(): void
    {
        foreach (QuickLink::whereNull('label_ar')->get() as $link) {
            $link->update(['label_ar' => $this->arabic($link->label)]);
        }
    }

    private function arabic(string $text): ?string
    {
        $translation = (string) trans($text, [], 'ar');

        return $translation === $text ? null : $translation;
    }

    /**
     * Image livrée => titre, auteur, licence, adresse de la licence, source.
     *
     * @return array<string, array{string, string, string, ?string, string}>
     */
    private function credits(): array
    {
        return [
            'images/card-personnel.jpg' => ['Stethoscope 1', 'ernstl', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/deed.fr', 'https://commons.wikimedia.org/wiki/File:Stethoscope_1.jpg'],
            'images/card-service.jpg' => ['Corridor for Clinical Physiology, NÄL hospital', 'W.carter', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr', 'https://commons.wikimedia.org/wiki/File:Corridor_for_Clinical_Physiology_-_N%C3%84L_hospital_1.jpg'],
            'images/card-etablissement.jpg' => ['Vue sur la montagne de Tlemcen', 'Riad Salih', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr', 'https://commons.wikimedia.org/wiki/File:Vue_sur_la_montagne_de_Tlemcen_-_20230315_183440.jpg'],
            'images/card-hospitalisation.jpg' => ['Modern hospital room with bed and sofa', 'JesusisGreat7', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr', 'https://commons.wikimedia.org/wiki/File:Modern_hospital_room_with_bed_and_sofa.jpg'],
            'images/card-rdv.jpg' => ['Open calendar, short notes scribbled', 'rawpixel.com', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr', 'https://www.rawpixel.com/image/3299160/free-photo-image-calendar-time-plan'],
            'images/card-recrutement.jpg' => ['Surgeons at Work', 'SSgt. Derrick C. Goode, U.S. Air Force', 'Domaine public', null, 'https://commons.wikimedia.org/wiki/File:Surgeons_at_Work.jpg'],
        ];
    }

    /**
     * Rubrique => colonne => libellé => adresse.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    private function menu(): array
    {
        return [
            'Patients & visiteurs' => [
                'Préparer ma venue' => [
                    'Prendre rendez-vous' => '/pages/prendre-rendez-vous',
                    'Préparer mon hospitalisation' => '/pages/preparer-mon-hospitalisation',
                    'Tarifs et frais de séjour' => '/pages/tarifs-et-frais-de-sejour',
                ],
                'Pendant mon séjour' => [
                    'Droits du patient' => '/pages/droits-du-patient',
                    'Visites et horaires' => '/pages/visites-et-horaires',
                    'Associations de patients' => '/pages/associations-de-patients',
                ],
            ],
            'Offre de soins' => [
                'Trouver' => [
                    'Un service médical' => '/services',
                    'Un professionnel de santé' => '/professionnels',
                    'Un établissement' => '/etablissements',
                    'Plan d’accès' => '/plan-d-acces',
                ],
                'Urgences' => [
                    'Que faire en cas d’urgence' => '/pages/urgences',
                ],
            ],
            'Recherche & innovation' => [
                'Recherche' => [
                    'Essais cliniques' => '/pages/essais-cliniques',
                    'Équipes de recherche' => '/pages/equipes-de-recherche',
                ],
                'Innovation' => [
                    'Projets innovants' => '/pages/projets-innovants',
                ],
            ],
            'Formation' => [
                'Se former' => [
                    'Écoles et instituts' => '/pages/ecoles-et-instituts',
                    'Formation continue' => '/pages/formation-continue',
                ],
            ],
            "L'hôpital" => [
                'Avis et événements' => [
                    'Appels d’offres' => '/appels-d-offres',
                    'Concours et recrutement' => '/concours',
                    'Formations et stages' => '/formations',
                    'Agenda' => '/agenda',
                ],
                'Découvrir' => [
                    'Qui sommes-nous ?' => '/a-propos',
                    'Nos directions' => '/directions',
                    'Actualités' => '/actualites',
                    'Recrutement' => '/pages/recrutement',
                ],
            ],
        ];
    }
}
