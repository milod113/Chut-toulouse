<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;

class QuickLink extends Model
{
    use HasArabicText;

    /** Icône => nom proposé à la saisie. */
    public const ICONS = [
        'arrow' => 'Flèche', 'calendar' => 'Calendrier', 'phone' => 'Téléphone', 'map' => 'Plan', 'document' => 'Document',
        'heart' => 'Cœur', 'users' => 'Personnes', 'search' => 'Loupe', 'mail' => 'Courrier',
    ];

    protected $fillable = ['label', 'label_ar', 'url', 'icon', 'sort_order'];
}
