<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ContactMessage extends Model
{
    public const TYPES = ['Demande d’information', 'Réclamation', 'Suggestion'];

    public const STATUSES = ['Nouveau', 'En cours', 'Traité'];

    protected $fillable = ['type', 'service_id', 'name', 'email', 'phone', 'subject', 'message', 'note', 'locale', 'status'];

    protected $attributes = ['status' => 'Nouveau'];

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
            'email' => 'encrypted',
            'phone' => 'encrypted',
            'subject' => 'encrypted',
            'message' => 'encrypted',
            'note' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ContactMessage $message): void {
            do {
                $reference = Str::upper(Str::random(8));
            } while (static::where('reference', $reference)->exists());

            $message->reference = $reference;
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
