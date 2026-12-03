<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class ActController extends SectionController
{
    protected string $section = 'acts';

    protected string $label = 'Actes';

    protected function fields(Service $service): array
    {
        return [
            'name' => ['label' => 'Nom de l’acte', 'rules' => ['required', 'string', 'max:255']],
            'unit_id' => $this->select('Unité', $this->unitOptions($service)),
            'description' => ['label' => 'Description', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea'],
            'preparation' => ['label' => 'Préparation du patient', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea'],
            'name_ar' => ['label' => 'Nom en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'description_ar' => ['label' => 'Description en arabe', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea', 'rtl' => true],
            'preparation_ar' => ['label' => 'Préparation en arabe', 'rules' => ['nullable', 'string', 'max:5000'], 'type' => 'textarea', 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Acte' => fn (Model $act): mixed => $act->name,
            'Unité' => fn (Model $act): mixed => $act->unit?->name,
        ];
    }
}
