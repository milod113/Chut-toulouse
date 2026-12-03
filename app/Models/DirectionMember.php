<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DirectionMember extends Model
{
    use HasArabicText;

    protected $fillable = ['direction_unit_id', 'title', 'first_name', 'last_name', 'role', 'role_ar', 'photo', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    protected static function booted(): void
    {
        static::deleted(function (DirectionMember $member): void {
            Direction::where('director_id', $member->id)->update(['director_id' => null]);
            DirectionUnit::where('head_id', $member->id)->update(['head_id' => null]);

            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
        });
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(DirectionUnit::class, 'direction_unit_id');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->title} {$this->first_name} {$this->last_name}");
    }

    public function displayRole(): string
    {
        return (string) $this->localized('role');
    }
}
