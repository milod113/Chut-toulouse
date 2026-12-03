<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Direction;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Galerie photos d’un service ou d’une direction, classée par album.
 */
trait ManagesGallery
{
    use ResizesImages;

    /**
     * @return array<string, array<string, mixed>>
     */
    private function galleryFields(Service|Direction $owner): array
    {
        return [
            'album' => ['label' => 'Album', 'rules' => ['required', 'string', 'max:255'], 'suggestions' => $owner->photos()->pluck('album')->unique()->values()->all()],
            'taken_on' => ['label' => 'Date (facultative)', 'rules' => ['nullable', 'date'], 'type' => 'date'],
            'caption' => ['label' => 'Légende', 'rules' => ['nullable', 'string', 'max:255']],
            'image' => ['label' => 'Remplacer la photo (facultatif)', 'rules' => ['nullable', ...self::IMAGE_RULES], 'type' => 'file'],
            'album_ar' => ['label' => 'Album en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'caption_ar' => ['label' => 'Légende en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Album' => fn (Model $photo): mixed => $photo->album,
            'Légende' => fn (Model $photo): mixed => $photo->caption,
            'Date' => fn (Model $photo): mixed => $photo->taken_on?->format('d/m/Y'),
        ];
    }

    protected function prepareUpload(UploadedFile $file): UploadedFile
    {
        return $this->resizeImage($file);
    }

    /**
     * Plusieurs photos peuvent être ajoutées en une fois : une fiche par photo.
     */
    private function storePhotos(Request $request, Service|Direction $owner): RedirectResponse
    {
        $fields = $this->galleryFields($owner);
        unset($fields['image']);

        $data = $request->validate([
            ...array_map(fn (array $field): array => $field['rules'], $fields),
            'images' => ['required', 'array', 'max:20'],
            'images.*' => self::IMAGE_RULES,
        ], attributes: [...array_map(fn (array $field): string => $field['label'], $fields), 'images' => 'Photos', 'images.*' => 'Photo']);

        $files = $data['images'];
        unset($data['images']);
        $published = true;

        foreach ($files as $file) {
            $published = $this->createRecord($request, $owner, $data, ['image' => $this->resizeImage($file)]);
        }

        return $this->backToList($owner, $published ? count($files).' photo(s) ajoutée(s).' : self::SENT);
    }
}
