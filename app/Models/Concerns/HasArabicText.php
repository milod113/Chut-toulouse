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
}
