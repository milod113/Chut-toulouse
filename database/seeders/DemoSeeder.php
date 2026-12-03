<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\Direction;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Données fictives pour essayer le site. Elles portent toutes la marque « [Exemple] » et
 * s’effacent avec « php artisan app:remove-demo ». Jamais appelé par DatabaseSeeder.
 *
 * Une rubrique qui contient déjà une saisie n’est pas complétée.
 */
class DemoSeeder extends Seeder
{
    public const MARKER = '[Exemple]';

    public const MARKER_AR = '[مثال]';

    /** Fin de l’adresse des comptes fictifs. */
    public const EMAIL_SUFFIX = '.exemple@example.com';

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Les données d’exemple ne sont pas installées sur un site en production.');

            return;
        }

        Service::orderBy('id')->get()->each($this->seedService(...));
        Direction::orderBy('sort_order')->get()->each($this->seedDirection(...));

        $this->seedNotices();
        $this->seedAnnouncements();
        $this->seedMessages();
        $this->seedChangeRequests();
        $this->call(DemoGuideSeeder::class);
    }

    private function seedService(Service $service): void
    {
        if ($service->practitioners()->doesntExist()) {
            $this->seedStaff($service);
        }

        $service->location ??= self::MARKER.' Bâtiment principal, 1er étage';
        $service->location_ar ??= self::MARKER_AR.' المبنى الرئيسي، الطابق الأول';
        $service->consultation_hours ??= self::MARKER.' Du dimanche au jeudi, de 8 h à 15 h';
        $service->consultation_hours_ar ??= self::MARKER_AR.' من الأحد إلى الخميس، من 8 سا إلى 15 سا';
        $service->save();

        if ($service->works()->doesntExist()) {
            $service->works()->create(['title' => $this->mark("Étude des dossiers du service {$service->name}"), 'type' => 'Recherche', 'status' => 'En cours', 'year' => now()->year, 'description' => 'Travail fictif.']);
            $service->works()->create(['title' => $this->mark('Amélioration de l’accueil des patients'), 'type' => 'Projet', 'status' => 'Terminé', 'year' => now()->year - 1, 'description' => 'Projet fictif.']);
        }

        if ($service->publications()->doesntExist()) {
            foreach ([1, 2] as $age) {
                $service->publications()->create(['title' => $this->mark("Publication {$age} du service {$service->name}"), 'authors' => 'Auteurs fictifs', 'journal' => 'Revue fictive', 'year' => now()->year - $age]);
            }
        }
    }

    private function seedStaff(Service $service): void
    {
        $unit = $service->units()->first();
        $staff = [
            ['Pr', 'Chef de service', 'Médical', 'Professeur'],
            ['Dr', 'Spécialiste', 'Médical', 'Praticien spécialiste'],
            ['Dr', 'Résident', 'Médical', 'Résident'],
            [null, 'Surveillant', 'Paramédical', 'Surveillant médical chef'],
            [null, 'Infirmier', 'Paramédical', 'Infirmier de santé publique'],
            [null, 'Secrétaire', 'Autre', 'Secrétaire médicale'],
        ];

        $people = collect($staff)->map(fn (array $person) => $service->practitioners()->create([
            'title' => $person[0],
            'first_name' => self::MARKER,
            'last_name' => $person[1],
            'category' => $person[2],
            'role' => $person[3],
            'unit_id' => $unit?->id,
            'is_visible' => true,
        ]));

        if ($service->chief_id === null) {
            $service->update(['chief_id' => $people[0]->id]);
        }

        if ($unit && $unit->chief_id === null) {
            $unit->update(['chief_id' => $people[1]->id]);
        }
    }

    private function seedDirection(Direction $direction): void
    {
        if ($direction->members()->doesntExist()) {
            $unit = $direction->units()->first();
            $director = $direction->members()->create(['first_name' => self::MARKER, 'last_name' => 'Directeur', 'role' => 'Directeur', 'role_ar' => 'المدير', 'is_visible' => true]);
            $head = $direction->members()->create(['first_name' => self::MARKER, 'last_name' => 'Chef de bureau', 'role' => 'Chef de bureau', 'role_ar' => 'رئيس المكتب', 'direction_unit_id' => $unit?->id, 'is_visible' => true]);

            if ($direction->director_id === null) {
                $direction->update(['director_id' => $director->id]);
            }

            if ($unit && $unit->head_id === null) {
                $unit->update(['head_id' => $head->id]);
            }
        }

        if ($direction->news()->doesntExist()) {
            $direction->news()->create([
                'title' => $this->mark("Actualité : {$direction->name}"),
                'title_ar' => self::MARKER_AR.' خبر : '.($direction->name_ar ?: $direction->name),
                'category' => 'Vie de l’hôpital',
                'excerpt' => 'Texte fictif pour voir la mise en page d’une actualité.',
                'content' => "Ceci est une actualité fictive.\n\nElle sert uniquement à essayer le site.",
                'published_at' => now()->subDays($direction->sort_order),
            ]);
        }

        if ($direction->documents()->doesntExist()) {
            $direction->documents()->create(['title' => $this->mark('Note d’information'), 'type' => 'Note', 'year' => now()->year, 'description' => 'Document fictif, sans fichier joint.']);
            $direction->documents()->create(['title' => $this->mark('Rapport d’activité'), 'type' => 'Rapport', 'year' => now()->year - 1, 'description' => 'Document fictif, sans fichier joint.']);
        }

        if ($direction->photos()->doesntExist() && extension_loaded('gd')) {
            foreach ([1, 2, 3] as $number) {
                $direction->photos()->create([
                    'album' => $this->mark('Album de démonstration'),
                    'album_ar' => self::MARKER_AR.' ألبوم تجريبي',
                    'caption' => $this->mark("Photo {$number}"),
                    'taken_on' => now()->subWeeks($number),
                    'image' => $this->placeholderImage($number),
                ]);
            }
        }
    }

    private function seedNotices(): void
    {
        $today = now('Africa/Algiers')->startOfDay();
        $date = fn (int $days): string => $today->copy()->addDays($days)->toDateString();

        $notices = [
            ['direction-des-moyens-materiels', 'tenders', 'Fourniture de consommables', ['reference' => 'EX-01', 'published_on' => $date(-3), 'deadline' => $date(20), 'deadline_time' => '12:00']],
            ['direction-des-moyens-materiels', 'tenders', 'Maintenance des équipements', ['reference' => 'EX-02', 'published_on' => $date(-60), 'deadline' => $date(-30), 'outcome' => 'Attribué']],
            ['direction-des-ressources-humaines', 'competitions', 'Concours sur titres', ['published_on' => $date(-5), 'deadline' => $date(15), 'positions' => 10]],
            ['direction-des-ressources-humaines', 'competitions', 'Examen professionnel', ['published_on' => $date(-90), 'deadline' => $date(-45), 'outcome' => 'Résultats publiés']],
            ['direction-des-ressources-humaines', 'trainings', 'Formation à l’hygiène hospitalière', ['starts_on' => $date(10), 'ends_on' => $date(12), 'deadline' => $date(5), 'location' => 'Salle de formation']],
            ['direction-generale', 'events', 'Journée portes ouvertes', ['starts_on' => $date(25), 'location' => 'Hall principal']],
            ['direction-generale', 'events', 'Réunion d’information', ['starts_on' => $date(-20), 'location' => 'Salle de réunion']],
        ];

        foreach ($notices as [$slug, $relation, $title, $fields]) {
            $direction = Direction::firstWhere('slug', $slug) ?? Direction::first();

            if ($direction === null) {
                return;
            }

            $direction->{$relation}()->firstOrCreate(['title' => $this->mark($title)], [...$fields, 'description' => 'Avis fictif, sans valeur.']);
        }
    }

    private function seedAnnouncements(): void
    {
        Announcement::firstOrCreate(['message' => $this->mark('Campagne de don de sang cette semaine')], [
            'message_ar' => self::MARKER_AR.' حملة للتبرع بالدم هذا الأسبوع',
            'level' => 'Information',
            'is_active' => true,
        ]);

        Announcement::firstOrCreate(['message' => $this->mark('Modification des horaires de visite')], [
            'level' => 'Important',
            'is_active' => false,
        ]);
    }

    private function seedMessages(): void
    {
        // Le contenu est chiffré : la recherche se fait après lecture.
        if (ContactMessage::all()->contains(fn (ContactMessage $message): bool => Str::startsWith($message->name, self::MARKER))) {
            return;
        }

        foreach (array_map(null, ContactMessage::TYPES, ContactMessage::STATUSES) as [$type, $status]) {
            ContactMessage::create([
                'type' => $type,
                'status' => $status,
                'service_id' => Service::value('id'),
                'name' => $this->mark('Visiteur'),
                'email' => 'visiteur'.self::EMAIL_SUFFIX,
                'subject' => $this->mark($type),
                'message' => 'Message fictif pour essayer la messagerie.',
                'locale' => 'fr',
            ]);
        }
    }

    /**
     * Une demande en attente, pour essayer la page « À valider ».
     */
    private function seedChangeRequests(): void
    {
        $service = Service::firstWhere('slug', 'cardiologie') ?? Service::first();

        if ($service === null || User::where('email', 'chef'.self::EMAIL_SUFFIX)->exists()) {
            return;
        }

        // Mot de passe aléatoire non communiqué : l’administrateur le redéfinit dans « Comptes » s’il veut essayer.
        $user = (new User)->forceFill([
            'name' => $this->mark('Chef de service'),
            'email' => 'chef'.self::EMAIL_SUFFIX,
            'password' => Str::random(40),
            'service_id' => $service->id,
        ]);
        $user->save();

        $name = $this->mark('Consultation de suivi');

        ChangeRequest::create([
            'service_id' => $service->id,
            'user_id' => $user->id,
            'section' => 'acts',
            'action' => 'create',
            'subject' => $name,
            'payload' => ['name' => $name, 'description' => 'Acte fictif proposé à la validation.'],
            'summary' => [
                ['label' => 'Nom', 'before' => null, 'after' => $name],
                ['label' => 'Description', 'before' => null, 'after' => 'Acte fictif proposé à la validation.'],
            ],
        ]);
    }

    private function mark(string $text): string
    {
        return self::MARKER.' '.$text;
    }

    /**
     * Une image unie marquée « EXEMPLE », pour ne pas présenter de fausses photos de l’hôpital.
     */
    private function placeholderImage(int $number): string
    {
        [$red, $green, $blue] = [[11, 79, 108], [31, 122, 120], [90, 104, 120]][$number - 1];

        $label = imagecreatetruecolor(120, 80);
        imagefill($label, 0, 0, imagecolorallocate($label, $red, $green, $blue));
        imagestring($label, 5, 28, 32, 'EXEMPLE', imagecolorallocate($label, 255, 255, 255));
        $image = imagescale($label, 960, 640, IMG_NEAREST_NEIGHBOUR);

        ob_start();
        imagejpeg($image, null, 85);
        $contents = (string) ob_get_clean();

        $path = 'photos/exemple-'.Str::random(20).'.jpg';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }
}
