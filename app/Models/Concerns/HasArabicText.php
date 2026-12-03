<?php

namespace App\Models\Concerns;

trait HasArabicText
{
    /**
     * La version arabe du champ si le site est affiché en arabe et qu’elle existe, sinon le français.
     */
    public function localized(string $field): ?string
    {
        $arabic = $this->getAttribute("{$field}_ar");

        return app()->isLocale('ar') && filled($arabic) ? $arabic : $this->getAttribute($field);
    }

    /**
     * Comme localized(), mais traduit un texte livré avec le site qui n’a pas encore de saisie arabe.
     */
    public function translated(string $field): string
    {
        $text = (string) $this->localized($field);

        return app()->isLocale('ar') && blank($this->getAttribute("{$field}_ar")) ? (string) __($text) : $text;
    }
}
