<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;

/**
 * Une valeur de l’établissement, traduite en gestes concrets (un par ligne).
 */
class CoreValue extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'name_ar', 'behaviours', 'behaviours_ar', 'icon', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    /**
     * @return list<string>
     */
    public function behaviourList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $this->localized('behaviours')))));
    }
}
