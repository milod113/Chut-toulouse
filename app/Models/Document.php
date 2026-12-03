<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasArabicText;

    public const TYPES = ['Note', 'Circulaire', 'Rapport', 'Formulaire', 'Autre document'];

    protected $fillable = ['title', 'title_ar', 'type', 'year', 'description', 'description_ar', 'file'];

    protected static function booted(): void
    {
        static::deleted(function (Document $record): void {
            if ($record->file) {
                Storage::disk('public')->delete($record->file);
            }
        });
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }
}
