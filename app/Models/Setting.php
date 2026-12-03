<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Un réglage saisi dans l’administration. Il remplace la valeur de même nom de config/hopital.php.
 */
class Setting extends Model
{
    /** Textes affichés sur le site qui ont une version arabe. */
    public const BILINGUAL = ['name', 'short_name', 'baseline', 'address', 'hero_line_1', 'hero_line_2'];

    public const SOCIAL = ['LinkedIn', 'Facebook', 'Instagram', 'YouTube'];

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'json'];

    public static function apply(): void
    {
        foreach (static::all() as $setting) {
            config(["hopital.{$setting->key}" => $setting->value]);
        }
    }

    /**
     * Le texte dans la langue affichée : la saisie arabe, sinon la traduction connue, sinon le français.
     */
    public static function text(string $key): string
    {
        $french = (string) config("hopital.{$key}");

        if (! app()->isLocale('ar')) {
            return $french;
        }

        return (string) (config("hopital.{$key}_ar") ?: __($french));
    }

    /**
     * La version arabe proposée dans le formulaire.
     */
    public static function arabic(string $key): string
    {
        $french = (string) config("hopital.{$key}");
        $translation = (string) trans($french, [], 'ar');

        return (string) (config("hopital.{$key}_ar") ?? ($translation === $french ? '' : $translation));
    }
}
