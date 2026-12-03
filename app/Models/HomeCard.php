<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomeCard extends Model
{
    use HasArabicText;

    public const COLORS = ['primary' => 'Bleu', 'secondary' => 'Vert'];

    public const CREDITS = ['credit_title', 'credit_author', 'credit_licence', 'credit_licence_url', 'credit_source'];

    protected $fillable = ['title', 'title_ar', 'url', 'image', 'color', 'sort_order', 'is_active', 'credit_title', 'credit_author', 'credit_licence', 'credit_licence_url', 'credit_source'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::deleted(fn (HomeCard $card) => self::deleteUpload($card->image));
    }

    /**
     * Seules les images envoyées depuis l’administration sont effacées ; celles livrées avec le site restent.
     */
    public static function deleteUpload(?string $image): void
    {
        if ($image !== null && Str::startsWith($image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }
    }
}
