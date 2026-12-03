<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Un service entièrement rempli de données FICTIVES, pour voir le rendu final.
 * Les personnes, travaux et publications n’existent pas.
 *
 * Tout ce qui est créé ou modifié est noté, puis effacé ou remis comme avant par « php artisan app:remove-demo ».
 * Relancer le seeder d’un service remplace sa démonstration précédente, sans toucher aux autres.
 * Les fiches saisies à la main (personnel, chef de service, bannière) sont conservées.
 */
abstract class DemoServiceSeeder extends Seeder
{
    private const RECORDS = 'demo_records';

    /** @var list<array{class-string<Model>, int}> */
    private array $created = [];

    /** @var list<array{class-string<Model>, int, array<string, mixed>}> */
    private array $updated = [];

    /** @var list<string> */
    private array $files = [];

    abstract protected function slug(): string;

    /**
     * Le contenu fictif du service.
     *
     * - presentation : champs de la fiche du service
     * - units : nom => [clé, description, description arabe, poste, nom arabe]
     * - staff : [clé, titre, prénom, nom, catégorie, fonction, clé d’unité] ; la clé d’une unité en fait son chef,
     *   la clé « chief » le chef de service s’il n’y en a pas déjà un
     * - acts : « update » nom => [description, préparation] ; « create » [nom, nom arabe, clé d’unité, description, préparation]
     * - works : [titre, type, état, ancienneté en années, clé d’unité, description]
     * - publications : [titre, auteurs, revue, ancienneté en années]
     * - banner : image de public/ ; gallery : [image de public/, légende, légende arabe]
     *
     * @return array<string, mixed>
     */
    abstract protected function content(): array;

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Les données d’exemple ne sont pas installées sur un site en production.');

            return;
        }

        $service = Service::firstWhere('slug', $this->slug());

        if ($service === null) {
            return;
        }

        self::removeKey(self::RECORDS.'.'.$this->slug());
        $this->removeMarkedExamples($service);
        $service->refresh();

        $content = $this->content();
        $units = $this->seedUnits($service, $content['units']);
        $people = $this->seedStaff($service, $units, $content['staff']);
        $this->seedPresentation($service, $content, $people['chief'] ?? null);
        $this->seedActs($service, $units, $content['acts']);
        $this->seedWorksAndPublications($service, $units, $content['works'], $content['publications']);
        $this->seedGallery($service, $content['gallery']);

        Setting::updateOrCreate(['key' => self::RECORDS.'.'.$this->slug()], ['value' => ['created' => $this->created, 'updated' => $this->updated, 'files' => $this->files]]);
    }

    /**
     * Efface toutes les démonstrations de services et remet les fiches modifiées dans leur état d’avant.
     */
    public static function removeAll(): int
    {
        return Setting::where('key', self::RECORDS)->orWhere('key', 'like', self::RECORDS.'.%')->pluck('key')
            ->sum(fn (string $key): int => self::removeKey($key));
    }

    private static function removeKey(string $key): int
    {
        $records = Setting::find($key)?->value;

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
        Setting::where('key', $key)->delete();

        return $count;
    }

    /**
     * Les fiches « [Exemple] » génériques du service laissent la place à la démonstration complète.
     */
    private function removeMarkedExamples(Service $service): void
    {
        $service->practitioners()->where('first_name', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
        $service->works()->where('title', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
        $service->publications()->where('title', 'like', DemoSeeder::MARKER.'%')->get()->each->delete();
    }

    /**
     * @param  array<string, array{string, string, string, string, 4?: string}>  $details
     * @return array<string, Model>
     */
    private function seedUnits(Service $service, array $details): array
    {
        $units = [];

        foreach ($details as $name => $detail) {
            [$key, $description, $arabic, $extension] = $detail;
            $unit = $service->units()->where('name', $name)->first()
                ?? $this->create($service->units()->make(['name' => $name, 'name_ar' => $detail[4] ?? null, 'sort_order' => $service->units()->max('sort_order') + 1]));
            $this->update($unit, ['description' => $description, 'description_ar' => $arabic, 'phone' => config('hopital.phone')." (poste {$extension})"]);
            $units[$key] = $unit;
        }

        return $units;
    }

    /**
     * @param  array<string, Model>  $units
     * @param  list<array{?string, ?string, string, string, string, string, ?string}>  $staff
     * @return array<string, Model>
     */
    private function seedStaff(Service $service, array $units, array $staff): array
    {
        $people = [];

        foreach ($staff as [$key, $title, $firstName, $lastName, $category, $role, $unit]) {
            $person = $this->create($service->practitioners()->make([
                'title' => $title, 'first_name' => $firstName, 'last_name' => $lastName, 'category' => $category,
                'role' => $role, 'specialty' => $category === 'Médical' ? $service->name : null,
                'unit_id' => $unit ? $units[$unit]->id : null, 'is_visible' => true,
            ]));

            if ($key !== null) {
                $people[$key] = $person;
            }
        }

        foreach ($units as $key => $unit) {
            if (isset($people[$key]) && $unit->chief_id === null) {
                $this->update($unit, ['chief_id' => $people[$key]->id]);
            }
        }

        return $people;
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function seedPresentation(Service $service, array $content, ?Model $chief): void
    {
        $this->update($service, $content['presentation']);

        if ($chief !== null && $service->chief_id === null) {
            $this->update($service, ['chief_id' => $chief->id]);
        }

        if ($service->banner === null && isset($content['banner'])) {
            $this->update($service, ['banner' => $this->copyImage($content['banner'], 'service')]);
        }
    }

    /**
     * @param  array<string, Model>  $units
     * @param  array{update: array<string, array{string, ?string}>, create: list<array{string, string, string, string, ?string}>}  $acts
     */
    private function seedActs(Service $service, array $units, array $acts): void
    {
        foreach ($service->acts as $act) {
            if (isset($acts['update'][$act->name])) {
                [$description, $preparation] = $acts['update'][$act->name];
                $this->update($act, array_filter(['description' => $description, 'preparation' => $preparation]));
            }
        }

        foreach ($acts['create'] as [$name, $arabic, $unit, $description, $preparation]) {
            $this->create($service->acts()->make(['name' => $name, 'name_ar' => $arabic, 'unit_id' => $units[$unit]->id, 'description' => $description, 'preparation' => $preparation]));
        }
    }

    /**
     * @param  array<string, Model>  $units
     * @param  list<array{string, string, string, int, string, string}>  $works
     * @param  list<array{string, string, string, int}>  $publications
     */
    private function seedWorksAndPublications(Service $service, array $units, array $works, array $publications): void
    {
        $year = (int) now()->year;

        foreach ($works as [$title, $type, $status, $age, $unit, $description]) {
            $this->create($service->works()->make(['title' => $title, 'type' => $type, 'status' => $status, 'year' => $year - $age, 'unit_id' => $units[$unit]->id, 'description' => $description]));
        }

        foreach ($publications as [$title, $authors, $journal, $age]) {
            $this->create($service->publications()->make(['title' => $title, 'authors' => $authors, 'journal' => $journal, 'year' => $year - $age]));
        }
    }

    /**
     * Seulement des photos libres de droits déjà utilisées sur le site (domaine public ou CC0).
     *
     * @param  list<array{string, string, string}>  $gallery
     */
    private function seedGallery(Service $service, array $gallery): void
    {
        foreach ($gallery as [$source, $caption, $captionArabic]) {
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
     * Note l’état d’avant de chaque champ, la première fois qu’il est modifié.
     *
     * @param  array<string, mixed>  $values
     */
    private function update(Model $model, array $values): void
    {
        $isCreated = collect($this->created)->contains(fn (array $entry): bool => $entry[0] === $model::class && $entry[1] === $model->getKey());

        if (! $isCreated) {
            $index = collect($this->updated)->search(fn (array $entry): bool => $entry[0] === $model::class && $entry[1] === $model->getKey());

            if ($index === false) {
                $this->updated[] = [$model::class, $model->getKey(), $model->only(array_keys($values))];
            } else {
                $this->updated[$index][2] = [...$model->only(array_keys($values)), ...$this->updated[$index][2]];
            }
        }

        $model->forceFill($values)->save();
    }

    /**
     * Les photos de galerie, supprimées avec leur fiche, n’ont pas besoin d’être notées (track: false).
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
