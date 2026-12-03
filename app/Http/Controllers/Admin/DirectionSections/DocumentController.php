<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;

class DocumentController extends SectionController
{
    protected string $section = 'documents';

    protected string $label = 'Documents';

    protected function fields(Direction $direction): array
    {
        return [
            'title' => ['label' => 'Titre', 'rules' => ['required', 'string', 'max:255']],
            'type' => $this->select('Type', array_combine(Document::TYPES, Document::TYPES), required: true),
            'year' => ['label' => 'Année', 'rules' => ['required', 'integer', 'min:1950', 'max:2100'], 'type' => 'number'],
            'description' => ['label' => 'Description', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea'],
            'file' => ['label' => 'Fichier PDF (10 Mo maximum)', 'type' => 'file', 'rules' => [$this->fileRequirement(), 'file', 'mimes:pdf', 'max:10240']],
            'title_ar' => ['label' => 'Titre en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'description_ar' => ['label' => 'Description en arabe', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea', 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Titre' => fn (Model $document): mixed => $document->title,
            'Type' => fn (Model $document): mixed => $document->type,
            'Année' => fn (Model $document): mixed => $document->year,
        ];
    }

    /** Le PDF est obligatoire à l’ajout, facultatif ensuite. */
    private function fileRequirement(): string
    {
        return request()->isMethod('post') ? 'required' : 'nullable';
    }
}
