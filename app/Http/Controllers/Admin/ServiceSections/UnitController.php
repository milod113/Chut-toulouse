<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class UnitController extends SectionController
{
    protected string $section = 'units';

    protected string $label = 'Unités';

    protected function fields(Service $service): array
    {
        return [
            'name' => ['label' => 'Nom de l’unité', 'rules' => ['required', 'string', 'max:255']],
            'chief_id' => $this->select('Chef d’unité (à choisir dans le personnel du service)', $this->staffOptions($service)),
            'description' => ['label' => 'Description', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea'],
            'phone' => ['label' => 'Téléphone', 'rules' => ['nullable', 'string', 'max:255']],
            'sort_order' => ['label' => 'Ordre d’affichage', 'rules' => ['required', 'integer', 'min:0', 'max:999'], 'type' => 'number'],
            'name_ar' => ['label' => 'Nom en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'description_ar' => ['label' => 'Description en arabe', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea', 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Unité' => fn (Model $unit): mixed => $unit->name,
            'Chef d’unité' => fn (Model $unit): mixed => $unit->chief?->full_name,
            'Personnel' => fn (Model $unit): mixed => $unit->practitioners()->count(),
        ];
    }
}
