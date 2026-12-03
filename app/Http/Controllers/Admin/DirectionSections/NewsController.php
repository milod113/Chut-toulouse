<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Models\Direction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class NewsController extends SectionController
{
    use ResizesImages;

    protected string $section = 'news';

    protected string $label = 'Actualités';

    protected function fields(Direction $direction): array
    {
        return [
            'title' => ['label' => 'Titre', 'rules' => ['required', 'string', 'max:255']],
            'published_at' => ['label' => 'Date de publication', 'rules' => ['required', 'date'], 'type' => 'date'],
            'category' => ['label' => 'Catégorie', 'rules' => ['nullable', 'string', 'max:255']],
            'excerpt' => ['label' => 'Résumé', 'rules' => ['nullable', 'string', 'max:1000'], 'type' => 'textarea'],
            'content' => ['label' => 'Texte', 'rules' => ['required', 'string', 'max:20000'], 'type' => 'textarea'],
            'photo' => ['label' => 'Photo (facultative)', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'], 'type' => 'file'],
            'title_ar' => ['label' => 'Titre en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'excerpt_ar' => ['label' => 'Résumé en arabe', 'rules' => ['nullable', 'string', 'max:1000'], 'type' => 'textarea', 'rtl' => true],
            'content_ar' => ['label' => 'Texte en arabe', 'rules' => ['nullable', 'string', 'max:20000'], 'type' => 'textarea', 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Titre' => fn (Model $article): mixed => $article->title,
            'Date' => fn (Model $article): mixed => $article->published_at?->format('d/m/Y'),
        ];
    }

    protected function prepareUpload(UploadedFile $file): UploadedFile
    {
        return $this->resizeImage($file);
    }
}
