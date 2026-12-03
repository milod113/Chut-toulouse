<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasArabicText;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'published_at', 'title_ar', 'category_ar', 'excerpt_ar', 'body_ar', 'direction_id', 'photo', 'content', 'content_ar'];

    protected $casts = ['published_at' => 'date'];

    protected static function booted(): void
    {
        // Les actualités ajoutées depuis une direction n’ont pas encore d’adresse ni d’image.
        static::creating(function (Article $article): void {
            if (blank($article->slug)) {
                $base = Str::limit(Str::slug($article->title), 200, '') ?: 'actualite';
                $slug = $base;

                for ($suffix = 2; static::where('slug', $slug)->exists(); $suffix++) {
                    $slug = "{$base}-{$suffix}";
                }

                $article->slug = $slug;
            }

            $article->image ??= 'images/news-1.svg';
        });

        static::deleted(function (Article $article): void {
            if ($article->photo) {
                Storage::disk('public')->delete($article->photo);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function imageUrl(): string
    {
        return $this->photo ? asset('storage/'.$this->photo) : asset($this->image ?? 'images/news-1.svg');
    }

    /** Le texte saisi simplement, enregistré en HTML échappé. */
    protected function content(): Attribute
    {
        return Attribute::make(
            get: fn (): string => self::toText($this->attributes['body'] ?? null),
            set: fn (?string $text): array => ['body' => self::toHtml($text)],
        );
    }

    protected function contentAr(): Attribute
    {
        return Attribute::make(
            get: fn (): string => self::toText($this->attributes['body_ar'] ?? null),
            set: fn (?string $text): array => ['body_ar' => self::toHtml($text)],
        );
    }

    public static function toHtml(?string $text): ?string
    {
        if (blank($text)) {
            return null;
        }

        return collect(preg_split('/(\r?\n){2,}/', trim($text)))
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e($paragraph), false).'</p>')
            ->implode('');
    }

    public static function toText(?string $html): string
    {
        $text = str_replace(["<br>\r\n", "<br>\n", '<br>', '</p>'], ["\n", "\n", "\n", "\n\n"], (string) $html);

        return trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5));
    }
}
