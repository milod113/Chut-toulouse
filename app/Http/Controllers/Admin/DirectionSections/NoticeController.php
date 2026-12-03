<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;
use App\Models\Notice;
use Illuminate\Database\Eloquent\Model;

abstract class NoticeController extends SectionController
{
    /**
     * @return array<string, array{label: string, rules: array<mixed>, type?: string, options?: array<mixed>, rtl?: bool}>
     */
    protected function noticeFields(string ...$names): array
    {
        $text = ['nullable', 'string', 'max:255'];
        $date = ['nullable', 'date'];
        $pdf = ['nullable', 'file', 'mimes:pdf', 'max:10240'];

        $all = [
            'reference' => ['label' => 'Référence ou numéro', 'rules' => $text],
            'title' => ['label' => 'Intitulé', 'rules' => ['required', 'string', 'max:255']],
            'description' => ['label' => 'Description, conditions et pièces demandées', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
            'location' => ['label' => 'Lieu (ou lieu de dépôt des dossiers)', 'rules' => $text],
            'positions' => ['label' => 'Nombre de postes', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:1', 'max:10000']],
            'published_on' => ['label' => 'Date de publication', 'type' => 'date', 'rules' => $date],
            'starts_on' => ['label' => 'Date de début', 'type' => 'date', 'rules' => ['required', 'date']],
            'ends_on' => ['label' => 'Date de fin (facultative)', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:starts_on']],
            'deadline' => ['label' => 'Date limite de dépôt ou d’inscription', 'type' => 'date', 'rules' => $date],
            'deadline_time' => ['label' => 'Heure limite (facultative)', 'type' => 'time', 'rules' => ['nullable', 'date_format:H:i']],
            'outcome' => $this->select('Décision (laisser vide : l’état suit la date limite)', array_combine(Notice::OUTCOMES, Notice::OUTCOMES)),
            'file' => ['label' => 'Avis ou cahier des charges (PDF, 10 Mo maximum)', 'type' => 'file', 'rules' => $pdf],
            'result_file' => ['label' => 'Résultats (PDF, 10 Mo maximum)', 'type' => 'file', 'rules' => $pdf],
            'title_ar' => ['label' => 'Intitulé en arabe', 'rtl' => true, 'rules' => $text],
            'description_ar' => ['label' => 'Description en arabe', 'type' => 'textarea', 'rtl' => true, 'rules' => ['nullable', 'string', 'max:10000']],
            'location_ar' => ['label' => 'Lieu en arabe', 'rtl' => true, 'rules' => $text],
        ];

        // Dans l’ordre demandé.
        return array_replace(array_flip($names), array_intersect_key($all, array_flip($names)));
    }

    protected function columns(): array
    {
        return [
            'Intitulé' => fn (Model $notice): mixed => $notice->title,
            'Date' => fn (Model $notice): mixed => ($notice->deadline ?? $notice->starts_on)?->format('d/m/Y'),
            'État' => fn (Model $notice): mixed => $notice->state(),
        ];
    }

    abstract protected function fields(Direction $direction): array;
}
