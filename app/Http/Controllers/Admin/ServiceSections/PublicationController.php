<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class PublicationController extends SectionController
{
    protected string $section = 'publications';

    protected string $label = 'Publications';

    protected function fields(Service $service): array
    {
        return [
            'title' => ['label' => 'Titre', 'rules' => ['required', 'string', 'max:255']],
            'authors' => ['label' => 'Auteurs', 'rules' => ['required', 'string', 'max:255']],
            'journal' => ['label' => 'Revue ou congrès', 'rules' => ['nullable', 'string', 'max:255']],
            'year' => ['label' => 'Année', 'rules' => ['required', 'integer', 'min:1950', 'max:2100'], 'type' => 'number'],
            'url' => ['label' => 'Lien ou DOI (adresse complète, https://…)', 'rules' => ['nullable', 'url:http,https', 'max:255'], 'type' => 'url'],
            'pdf' => ['label' => 'Fichier PDF (10 Mo maximum)', 'rules' => ['nullable', 'file', 'mimes:pdf', 'max:10240'], 'type' => 'file'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Titre' => fn (Model $publication): mixed => $publication->title,
            'Auteurs' => fn (Model $publication): mixed => $publication->authors,
            'Année' => fn (Model $publication): mixed => $publication->year,
        ];
    }
}
