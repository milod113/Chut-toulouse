<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Practitioner extends Model
{
    protected $fillable = ['first_name', 'last_name', 'title', 'specialty', 'service_id'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->title} {$this->first_name} {$this->last_name}");
    }
}
