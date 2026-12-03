<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Models\Service;
use App\Models\Work;
use Illuminate\Database\Eloquent\Model;

class WorkController extends SectionController
{
    protected string $section = 'works';

    protected string $label = 'Travaux';

    protected function fields(Service $service): array
    {
        return [
            'title' => ['label' => 'Titre', 'rules' => ['required', 'string', 'max:255']],
            'type' => $this->select('Type', array_combine(Work::TYPES, Work::TYPES), required: true),
            'status' => $this->select('État', array_combine(Work::STATUSES, Work::STATUSES), required: true),
            'year' => ['label' => 'Année', 'rules' => ['nullable', 'integer', 'min:1950', 'max:2100'], 'type' => 'number'],
            'unit_id' => $this->select('Unité', $this->unitOptions($service)),
            'description' => ['label' => 'Description', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea'],
            'title_ar' => ['label' => 'Titre en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'description_ar' => ['label' => 'Description en arabe', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea', 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Titre' => fn (Model $work): mixed => $work->title,
            'Type' => fn (Model $work): mixed => $work->type,
            'État' => fn (Model $work): mixed => $work->status,
            'Année' => fn (Model $work): mixed => $work->year,
        ];
    }
}
