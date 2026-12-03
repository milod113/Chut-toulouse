<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Models\Direction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PhotoController extends SectionController
{
    use ResizesImages;

    protected string $section = 'photos';

    protected string $label = 'Galerie';

    protected function fields(Direction $direction): array
    {
        return [
            'album' => ['label' => 'Album', 'rules' => ['required', 'string', 'max:255'], 'suggestions' => $direction->photos()->pluck('album')->unique()->values()->all()],
            'taken_on' => ['label' => 'Date (facultative)', 'rules' => ['nullable', 'date'], 'type' => 'date'],
            'caption' => ['label' => 'Légende', 'rules' => ['nullable', 'string', 'max:255']],
            'image' => ['label' => 'Remplacer la photo (facultatif)', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'], 'type' => 'file'],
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
    public function store(Request $request, Direction $direction): RedirectResponse
    {
        $fields = $this->fields($direction);
        unset($fields['image']);

        $data = $request->validate([
            ...array_map(fn (array $field): array => $field['rules'], $fields),
            'images' => ['required', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'],
        ], attributes: [...array_map(fn (array $field): string => $field['label'], $fields), 'images' => 'Photos', 'images.*' => 'Photo']);

        $files = $data['images'];
        unset($data['images']);
        $published = true;

        foreach ($files as $file) {
            $published = $this->createRecord($request, $direction, $data, ['image' => $this->resizeImage($file)]);
        }

        return $this->backToList($direction, $published ? count($files).' photo(s) ajoutée(s).' : self::SENT);
    }
}
