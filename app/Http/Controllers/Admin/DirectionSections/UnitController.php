<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;
use Illuminate\Database\Eloquent\Model;

class UnitController extends SectionController
{
    protected string $section = 'units';

    protected string $label = 'Organisation';

    protected function fields(Direction $direction): array
    {
        return [
            'name' => ['label' => 'Nom de la sous-direction ou du bureau', 'rules' => ['required', 'string', 'max:255']],
            'head_id' => $this->select('Responsable (à choisir dans l’équipe)', $this->memberOptions($direction)),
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
            'Nom' => fn (Model $unit): mixed => $unit->name,
            'Responsable' => fn (Model $unit): mixed => $unit->head?->full_name,
            'Personnel' => fn (Model $unit): mixed => $unit->members()->count(),
        ];
    }
}
