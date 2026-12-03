<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasArabicText;

    protected $fillable = ['album', 'album_ar', 'taken_on', 'caption', 'caption_ar', 'image'];

    protected $casts = ['taken_on' => 'date'];

    protected static function booted(): void
    {
        static::deleted(function (Photo $record): void {
            if ($record->image) {
                Storage::disk('public')->delete($record->image);
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }
}
