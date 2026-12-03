<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Une fiche PDF destinée aux patients, en français et/ou en arabe.
 */
class PatientGuide extends Model
{
    use HasArabicText;

    public const TYPES = ['Préparer un examen', 'Après une intervention', 'Hospitalisation', 'Mieux vivre avec sa maladie', 'Formulaire'];

    protected $fillable = ['service_id', 'type', 'title', 'title_ar', 'description', 'description_ar', 'file', 'file_ar'];

    protected static function booted(): void
    {
        static::deleted(function (PatientGuide $guide): void {
            Storage::disk('public')->delete(array_values(array_filter([$guide->file, $guide->file_ar])));
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Seuls les guides qui ont un fichier sont proposés au public.
     *
     * @param  Builder<PatientGuide>  $query
     */
    public function scopeDownloadable(Builder $query): void
    {
        $query->where(fn (Builder $files) => $files->whereNotNull('file')->orWhereNotNull('file_ar'));
    }

    /**
     * Les fichiers à proposer, celui de la langue affichée en premier.
     *
     * @return list<array{lang: string, url: string, size: ?string}>
     */
    public function downloads(): array
    {
        $files = ['fr' => $this->file, 'ar' => $this->file_ar];

        if (app()->isLocale('ar')) {
            $files = array_reverse($files, true);
        }

        $downloads = [];

        foreach (array_filter($files) as $lang => $path) {
            $bytes = Storage::disk('public')->exists($path) ? Storage::disk('public')->size($path) : null;
            $downloads[] = [
                'lang' => $lang,
                'url' => asset('storage/'.$path),
                'size' => $bytes === null ? null : max(1, (int) round($bytes / 1024)).' Ko',
            ];
        }

        return $downloads;
    }
}
