<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    protected $fillable = ['title', 'authors', 'journal', 'year', 'url', 'pdf'];

    protected static function booted(): void
    {
        static::deleted(function (Publication $publication): void {
            if ($publication->pdf) {
                Storage::disk('public')->delete($publication->pdf);
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
