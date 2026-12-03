<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Models\Practitioner;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class StaffController extends SectionController
{
    protected string $section = 'practitioners';

    protected string $label = 'Personnel';

    protected function fields(Service $service): array
    {
        return [
            'title' => ['label' => 'Titre (Pr, Dr)', 'rules' => ['nullable', 'string', 'max:20']],
            'first_name' => ['label' => 'Prénom', 'rules' => ['required', 'string', 'max:255']],
            'last_name' => ['label' => 'Nom', 'rules' => ['required', 'string', 'max:255']],
            'category' => $this->select('Catégorie', array_combine(array_keys(Practitioner::CATEGORIES), array_keys(Practitioner::CATEGORIES)), required: true),
            'role' => ['label' => 'Fonction ou grade', 'rules' => ['nullable', 'string', 'max:255'], 'suggestions' => Practitioner::ROLES],
            'specialty' => ['label' => 'Spécialité', 'rules' => ['nullable', 'string', 'max:255']],
            'unit_id' => $this->select('Unité', $this->unitOptions($service)),
            'photo' => ['label' => 'Photo (JPG, PNG ou WebP, 2 Mo maximum)', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'type' => 'file'],
            'is_visible' => ['label' => 'Afficher sur le site public (la personne a donné son accord)', 'rules' => ['sometimes', 'boolean'], 'type' => 'checkbox'],
            'role_ar' => ['label' => 'Fonction ou grade en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nom' => fn (Model $person): mixed => $person->full_name,
            'Catégorie' => fn (Model $person): mixed => $person->category,
            'Fonction' => fn (Model $person): mixed => $person->role,
            'Unité' => fn (Model $person): mixed => $person->unit?->name,
            'Sur le site' => fn (Model $person): mixed => $person->is_visible ? 'Affiché' : 'Masqué',
        ];
    }
}
