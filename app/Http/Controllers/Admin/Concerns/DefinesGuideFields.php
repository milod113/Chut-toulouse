<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\PatientGuide;
use Illuminate\Http\Request;

/**
 * Les champs d’un guide patient, saisi par l’administrateur ou par un service.
 */
trait DefinesGuideFields
{
    private const PDF_RULES = ['nullable', 'file', 'mimes:pdf', 'max:10240'];

    /**
     * @return array<string, array<string, mixed>>
     */
    private function guideFields(): array
    {
        $types = array_combine(PatientGuide::TYPES, PatientGuide::TYPES);

        return [
            'title' => ['label' => 'Titre du guide', 'rules' => ['required', 'string', 'max:255']],
            'type' => ['label' => 'Type', 'type' => 'select', 'options' => $types, 'rules' => ['required', 'in:'.implode(',', PatientGuide::TYPES)]],
            'description' => ['label' => 'À quoi sert ce guide (facultatif)', 'rules' => ['nullable', 'string', 'max:1000'], 'type' => 'textarea'],
            'file' => ['label' => 'Fichier PDF en français (10 Mo maximum)', 'rules' => self::PDF_RULES, 'type' => 'file'],
            'title_ar' => ['label' => 'Titre en arabe', 'rules' => ['nullable', 'string', 'max:255'], 'rtl' => true],
            'description_ar' => ['label' => 'Description en arabe', 'rules' => ['nullable', 'string', 'max:1000'], 'type' => 'textarea', 'rtl' => true],
            'file_ar' => ['label' => 'Fichier PDF en arabe (10 Mo maximum)', 'rules' => self::PDF_RULES, 'type' => 'file'],
        ];
    }

    private function requireOnePdf(Request $request): void
    {
        $request->validate(['file' => ['required_without:file_ar']], ['file.required_without' => 'Joignez au moins un fichier PDF, en français ou en arabe.']);
    }
}
