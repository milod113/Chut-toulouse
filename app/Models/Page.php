<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasArabicText;

    public const SECTIONS = ['Patients et visiteurs', 'Recherche et innovation', 'Formation et emploi', 'À propos du site'];

    protected $fillable = ['section', 'title', 'slug', 'summary', 'phones', 'content', 'is_validated', 'title_ar', 'summary_ar', 'phones_ar', 'content_ar'];

    protected $casts = ['is_validated' => 'boolean', 'is_locked' => 'boolean'];

    /** La page « Qui sommes-nous ? » a sa propre adresse et sa propre mise en page. */
    public const ABOUT = 'a-propos';

    public const VALUES = 'nos-valeurs';

    /** Les pages qui ont leur propre adresse. */
    public const OWN_ADDRESS = [self::ABOUT, self::VALUES];

    protected static function booted(): void
    {
        // Une page supprimée disparaît aussi du menu et des raccourcis.
        static::deleted(function (Page $page): void {
            MenuItem::where('url', $page->publicPath())->delete();
            QuickLink::where('url', $page->publicPath())->delete();
            HomeCard::where('url', $page->publicPath())->update(['is_active' => false]);
        });
    }

    public function publicPath(): string
    {
        return in_array($this->slug, self::OWN_ADDRESS, true) ? "/{$this->slug}" : "/pages/{$this->slug}";
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Le contenu est rédigé en Markdown. Le HTML saisi est échappé.
     */
    public function contentHtml(): string
    {
        return Str::markdown($this->localized('content'), [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            // Un retour à la ligne saisi reste un retour à la ligne sur le site.
            'renderer' => ['soft_break' => '<br>
'],
        ]);
    }

    /**
     * Une ligne « Libellé | numéro » par numéro à appeler.
     *
     * @return list<array{label: string, number: string, dial: string}>
     */
    public function callNumbers(): array
    {
        return Str::of((string) $this->localized('phones'))
            ->explode("\n")
            ->filter(fn (string $line): bool => str_contains($line, '|'))
            ->map(function (string $line): array {
                [$label, $number] = array_map('trim', explode('|', $line, 2));

                return ['label' => $label, 'number' => $number, 'dial' => preg_replace('/[^0-9+]/', '', $number)];
            })
            ->values()
            ->all();
    }
}
