<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Models\Direction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class MemberController extends SectionController
{
    use ResizesImages;

    protected string $section = 'members';

    protected string $label = 'Équipe';

    protected function fields(Direction $direction): array
    {
        return [
            'title' => ['label' => 'Titre (M., Mme, Dr)', 'rules' => ['nullable', 'string', 'max:20']],
            'first_name' => ['label' => 'Prénom', 'rules' => ['required', 'string', 'max:255']],
            'last_name' => ['label' => 'Nom', 'rules' => ['required', 'string', 'max:255']],
            'role' => ['label' => 'Fonction', 'rules' => ['nullable', 'string', 'max:255']],
            'direction_unit_id' => $this->select('Sous-direction ou bureau', $this->unitOptions($direction)),
            'photo' => ['label' => 'Photo (JPG, PNG ou WebP, 8 Mo maximum)', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'], 'type' => 'file'],
            'is_visible' => ['label' => 'Afficher sur le site public (la personne a donné son accord)', 'rules' => ['sometimes', 'boolean'], 'type' => 'checkbox'],
            'role_ar' => ['label' => 'Fonction en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nom' => fn (Model $member): mixed => $member->full_name,
            'Fonction' => fn (Model $member): mixed => $member->role,
            'Rattachement' => fn (Model $member): mixed => $member->unit?->name,
            'Sur le site' => fn (Model $member): mixed => $member->is_visible ? 'Affiché' : 'Masqué',
        ];
    }

    protected function prepareUpload(UploadedFile $file): UploadedFile
    {
        return $this->resizeImage($file);
    }
}
