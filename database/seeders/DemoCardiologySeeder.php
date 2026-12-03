<?php

namespace Database\Seeders;

use App\Models\Practitioner;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Un service de cardiologie entièrement rempli de données FICTIVES, pour voir le rendu final.
 * Les personnes, travaux et publications n’existent pas.
 *
 * Tout ce qui est créé ou modifié est noté, puis effacé ou remis comme avant par « php artisan app:remove-demo ».
 * Relancer ce seeder remplace la démonstration précédente.
 */
class DemoCardiologySeeder extends Seeder
{
    private const RECORDS = 'demo_records';

    /** @var list<array{class-string<Model>, int}> */
    private array $created = [];

    /** @var list<array{class-string<Model>, int, array<string, mixed>}> */
    private array $updated = [];

    /** @var list<string> */
    private array $files = [];

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Les données d’exemple ne sont pas installées sur un site en production.');

            return;
        }

        $service = Service::firstWhere('slug', 'cardiologie');

        if ($service === null) {
            return;
        }

        self::remove();
        $this->removeMarkedExamples($service);
        $service->refresh();

        $units = $this->seedUnits($service);
        $people = $this->seedStaff($service, $units);
        $this->seedPresentation($service, $people['chief']);
        $this->seedActs($service, $units);
        $this->seedWorksAndPublications($service, $units);
        $this->seedGallery($service);

        Setting::updateOrCreate(['key' => self::RECORDS], ['value' => ['created' => $this->created, 'updated' => $this->updated, 'files' => $this->files]]);
    }

    /**
     * Efface ce que ce seeder a créé et remet ce qu’il a modifié dans son état d’avant.
     */
    public static function remove(): int
    {
        $records = Setting::find(self::RECORDS)?->value;

        if (! $records) {
            return 0;
        }

        foreach ($records['updated'] ?? [] as [$class, $id, $attributes]) {
            $class::find($id)?->forceFill($attributes)->save();
        }

        $count = 0;

        foreach (array_reverse($records['created'] ?? []) as [$class, $id]) {
            $count += (int) (bool) $class::find($id)?->delete();
        }

        Storage::disk('public')->delete($records['files'] ?? []);
        Setting::where('key', self::RECORDS)->delete();

        return $count;
    }

    /**
     * Les fiches « [Exemple] » génériques de ce service laissent la place à la démonstration complète.
     */
    private function removeMarkedExamples(Service $service): void
    {
        $service->practitioners()->where('first_name', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
        $service->works()->where('title', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
        $service->publications()->where('title', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
    }

    /**
     * @return array<string, Unit>
     */
    private function seedUnits(Service $service): array
    {
        $details = [
            'Consultation de cardiologie' => ['consultation', 'Consultations programmées, suivi des patients cardiaques et avis pour les autres services.', 'الفحوصات المبرمجة ومتابعة مرضى القلب وتقديم الرأي للمصالح الأخرى.', '210'],
            'Explorations fonctionnelles' => ['explorations', 'Électrocardiogrammes, échographies cardiaques, Holter et épreuves d’effort.', 'تخطيط القلب وتخطيط صدى القلب والهولتر واختبارات الجهد.', '214'],
            'Soins intensifs cardiologiques' => ['intensive', 'Surveillance continue des patients en phase aiguë : infarctus, troubles graves du rythme, insuffisance cardiaque sévère.', 'مراقبة مستمرة للمرضى في المرحلة الحادة: الجلطة، اضطرابات النظم الخطيرة، القصور القلبي الحاد.', '220'],
            'Hospitalisation' => ['ward', 'Prise en charge des patients hospitalisés pour un bilan ou un traitement.', 'التكفل بالمرضى المقيمين من أجل الفحص أو العلاج.', '225'],
        ];
        $units = [];

        foreach ($details as $name => [$key, $description, $arabic, $extension]) {
            $unit = $service->units()->where('name', $name)->first()
                ?? $this->create($service->units()->make(['name' => $name, 'sort_order' => count($units) + 1]));
            $this->update($unit, ['description' => $description, 'description_ar' => $arabic, 'phone' => config('hopital.phone')." (poste {$extension})"]);
            $units[$key] = $unit;
        }

        return $units;
    }

    /**
     * @param  array<string, Unit>  $units
     * @return array<string, Practitioner>
     */
    private function seedStaff(Service $service, array $units): array
    {
        // [clé, titre, prénom, nom, catégorie, fonction, unité]
        $staff = [
            ['chief', 'Pr', 'Karim', 'Bensalem', 'Médical', 'Professeur', 'consultation'],
            ['explorations', 'Pr', 'Nadia', 'Hamidi', 'Médical', 'Maître de conférences A', 'explorations'],
            ['intensive', 'Dr', 'Yacine', 'Mebarki', 'Médical', 'Maître de conférences B', 'intensive'],
            ['ward', 'Dr', 'Samira', 'Belkacem', 'Médical', 'Maître assistant', 'ward'],
            ['consultation', 'Dr', 'Rachid', 'Ouali', 'Médical', 'Maître assistant', 'consultation'],
            [null, 'Dr', 'Leïla', 'Kaddour', 'Médical', 'Praticien spécialiste', 'explorations'],
            [null, 'Dr', 'Sofiane', 'Haddad', 'Médical', 'Praticien spécialiste', 'intensive'],
            [null, 'Dr', 'Imane', 'Zerrouki', 'Médical', 'Résident', 'ward'],
            [null, 'Dr', 'Walid', 'Benamar', 'Médical', 'Résident', 'intensive'],
            [null, 'Dr', 'Asma', 'Boudiaf', 'Médical', 'Résident', 'consultation'],
            [null, null, 'Fatima', 'Rahmani', 'Paramédical', 'Surveillant médical chef', null],
            [null, null, 'Mohamed', 'Saidi', 'Paramédical', 'Infirmier de santé publique', 'intensive'],
            [null, null, 'Amina', 'Cherif', 'Paramédical', 'Infirmier de santé publique', 'ward'],
            [null, null, 'Hakim', 'Bouziane', 'Paramédical', 'Infirmier de santé publique', 'explorations'],
            [null, null, 'Khadidja', 'Mansouri', 'Paramédical', 'Aide-soignant', 'ward'],
            [null, null, 'Souad', 'Tahraoui', 'Autre', 'Secrétaire médicale', 'consultation'],
            [null, null, 'Omar', 'Lakhdari', 'Autre', 'Brancardier', null],
        ];
        $people = [];

        foreach ($staff as [$key, $title, $firstName, $lastName, $category, $role, $unit]) {
            $person = $this->create($service->practitioners()->make([
                'title' => $title, 'first_name' => $firstName, 'last_name' => $lastName, 'category' => $category,
                'role' => $role, 'specialty' => $category === 'Médical' ? 'Cardiologie' : null,
                'unit_id' => $unit ? $units[$unit]->id : null, 'is_visible' => true,
            ]));

            if ($key !== null) {
                $people[$key] = $person;
            }
        }

        foreach (['explorations', 'intensive', 'ward', 'consultation'] as $unit) {
            $this->update($units[$unit], ['chief_id' => $people[$unit]->id]);
        }

        return $people;
    }

    private function seedPresentation(Service $service, Practitioner $chief): void
    {
        $this->update($service, [
            'chief_id' => $chief->id,
            'phone' => config('hopital.phone').' (poste 200)',
            'email' => 'cardiologie.exemple@example.com',
            'beds' => 42,
            'location' => 'Pavillon B, 2e étage',
            'location_ar' => 'الجناح ب، الطابق الثاني',
            'consultation_hours' => 'Du dimanche au jeudi, de 8 h 30 à 14 h, sur rendez-vous',
            'consultation_hours_ar' => 'من الأحد إلى الخميس، من 8:30 إلى 14:00، بموعد مسبق',
            'description' => 'Le service de cardiologie prend en charge les maladies du cœur et des vaisseaux : insuffisance cardiaque, maladie coronaire, troubles du rythme, hypertension artérielle sévère et valvulopathies. Il accueille les patients en consultation, en hospitalisation et en soins intensifs, et dispose d’un plateau d’explorations non invasives.',
            'description_ar' => 'تتكفل مصلحة أمراض القلب بأمراض القلب والأوعية: القصور القلبي، أمراض الشرايين التاجية، اضطرابات النظم، ارتفاع الضغط الحاد وأمراض الصمامات. وتستقبل المرضى في الفحوصات والاستشفاء والعناية المركزة، وتتوفر على وحدة للاستكشافات غير الجراحية.',
            'missions' => "Diagnostic et traitement des maladies cardiovasculaires.\nPrise en charge des urgences cardiologiques, jour et nuit.\nPrévention et éducation thérapeutique des patients.\nFormation des étudiants en médecine et des résidents.\nRecherche clinique en cardiologie.",
            'missions_ar' => "تشخيص أمراض القلب والأوعية وعلاجها.\nالتكفل بالاستعجالات القلبية ليلاً ونهاراً.\nالوقاية والتثقيف العلاجي للمرضى.\nتكوين طلبة الطب والأطباء المقيمين.\nالبحث السريري في أمراض القلب.",
        ]);

        if ($service->banner === null) {
            $this->update($service, ['banner' => $this->copyImage('images/card-service.jpg', 'service')]);
        }
    }

    /**
     * @param  array<string, Unit>  $units
     */
    private function seedActs(Service $service, array $units): void
    {
        $descriptions = [
            'Consultation de cardiologie' => ['Examen clinique, lecture des examens et adaptation du traitement.', 'Apportez votre lettre d’orientation, vos ordonnances et vos derniers examens.'],
            'Électrocardiogramme' => ['Enregistrement de l’activité électrique du cœur, en quelques minutes et sans douleur.', null],
            'Échocardiographie' => ['Échographie du cœur pour étudier les cavités, les valves et la contraction.', null],
            'Holter rythmique' => ['Enregistrement du rythme cardiaque pendant 24 heures, à domicile.', 'Prévoyez de revenir le lendemain pour retirer l’appareil. Pas de douche pendant l’enregistrement.'],
        ];

        foreach ($service->acts as $act) {
            if (isset($descriptions[$act->name])) {
                $this->update($act, array_filter(['description' => $descriptions[$act->name][0], 'preparation' => $descriptions[$act->name][1]]));
            }
        }

        foreach ([
            ['Épreuve d’effort', 'تخطيط القلب بالجهد', 'explorations', 'Électrocardiogramme enregistré pendant un effort sur vélo, sous surveillance médicale.', 'Venez en tenue de sport et ne prenez pas de repas copieux dans les deux heures qui précèdent.'],
            ['Holter tensionnel (MAPA)', 'قياس الضغط الشرياني المتنقل', 'explorations', 'Mesure automatique de la tension artérielle pendant 24 heures.', null],
            ['Cardioversion électrique', 'تقويم نظم القلب الكهربائي', 'intensive', 'Retour à un rythme normal par un choc électrique bref, sous anesthésie courte.', 'Restez à jeun depuis minuit. Une personne doit vous raccompagner.'],
            ['Éducation thérapeutique', 'التثقيف العلاجي', 'ward', 'Séances pour mieux connaître sa maladie, son traitement et les signes qui doivent alerter.', null],
        ] as [$name, $arabic, $unit, $description, $preparation]) {
            $this->create($service->acts()->make(['name' => $name, 'name_ar' => $arabic, 'unit_id' => $units[$unit]->id, 'description' => $description, 'preparation' => $preparation]));
        }
    }

    /**
     * @param  array<string, Unit>  $units
     */
    private function seedWorksAndPublications(Service $service, array $units): void
    {
        $year = (int) now()->year;

        foreach ([
            ['Registre des syndromes coronariens aigus de la région de Tlemcen', 'Recherche', 'En cours', $year, 'intensive', 'Suivi des patients admis pour un infarctus : délais de prise en charge et évolution à un an.'],
            ['Insuffisance cardiaque : parcours de soins après la sortie', 'Projet', 'En cours', $year, 'ward', 'Consultation infirmière et appel téléphonique à J7 pour réduire les réhospitalisations.'],
            ['Hypertension artérielle du sujet jeune : étude de 200 cas', 'Thèse', 'Terminé', $year - 1, 'consultation', 'Thèse de doctorat en sciences médicales.'],
            ['Mise en place de l’épreuve d’effort', 'Projet', 'Terminé', $year - 2, 'explorations', 'Formation de l’équipe et ouverture de l’activité.'],
        ] as [$title, $type, $status, $workYear, $unit, $description]) {
            $this->create($service->works()->make(['title' => $title, 'type' => $type, 'status' => $status, 'year' => $workYear, 'unit_id' => $units[$unit]->id, 'description' => $description]));
        }

        foreach ([
            ['Profil des patients hospitalisés pour insuffisance cardiaque : expérience d’un centre universitaire', 'K. Bensalem, S. Belkacem, I. Zerrouki', 'Revue de démonstration en cardiologie', $year - 1],
            ['Délais de prise en charge de l’infarctus du myocarde dans l’ouest algérien', 'Y. Mebarki, S. Haddad, K. Bensalem', 'Revue de démonstration en cardiologie', $year - 1],
            ['Apport du Holter dans l’exploration des palpitations', 'N. Hamidi, L. Kaddour', 'Cahiers de démonstration médicale', $year - 2],
            ['Observance du traitement antihypertenseur : enquête en consultation', 'R. Ouali, A. Boudiaf, K. Bensalem', 'Cahiers de démonstration médicale', $year - 3],
        ] as [$title, $authors, $journal, $publicationYear]) {
            $this->create($service->publications()->make(compact('title', 'authors', 'journal') + ['year' => $publicationYear]));
        }
    }

    /**
     * Photos libres de droits déjà utilisées sur le site (domaine public ou CC0).
     */
    private function seedGallery(Service $service): void
    {
        foreach ([
            ['images/card-service.jpg', 'Couloir des explorations', 'رواق الاستكشافات'],
            ['images/card-hospitalisation.jpg', 'Chambre d’hospitalisation', 'غرفة الاستشفاء'],
            ['images/card-recrutement.jpg', 'Une intervention au bloc', 'تدخل في قاعة العمليات'],
        ] as [$source, $caption, $captionArabic]) {
            $this->create($service->photos()->make([
                'album' => 'Le service', 'album_ar' => 'المصلحة', 'caption' => $caption, 'caption_ar' => $captionArabic,
                'taken_on' => now()->subMonth()->toDateString(), 'image' => $this->copyImage($source, 'photos', track: false),
            ]));
        }
    }

    private function create(Model $model): Model
    {
        $model->save();
        $this->created[] = [$model::class, $model->getKey()];

        return $model;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function update(Model $model, array $values): void
    {
        $alreadyNoted = collect($this->updated)->contains(fn (array $entry): bool => $entry[0] === $model::class && $entry[1] === $model->getKey())
            || collect($this->created)->contains(fn (array $entry): bool => $entry[0] === $model::class && $entry[1] === $model->getKey());

        if (! $alreadyNoted) {
            $this->updated[] = [$model::class, $model->getKey(), $model->only(array_keys($values))];
        } else {
            foreach ($this->updated as $index => [$class, $id, $original]) {
                if ($class === $model::class && $id === $model->getKey()) {
                    $this->updated[$index][2] = [...$model->only(array_keys($values)), ...$original];
                }
            }
        }

        $model->forceFill($values)->save();
    }

    /**
     * Les photos supprimées avec leur fiche n’ont pas besoin d’être notées (track: false).
     */
    private function copyImage(string $source, string $directory, bool $track = true): string
    {
        $path = "{$directory}/exemple-".Str::random(20).'.jpg';
        Storage::disk('public')->put($path, file_get_contents(public_path($source)));

        if ($track) {
            $this->files[] = $path;
        }

        return $path;
    }
}
