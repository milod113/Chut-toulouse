<?php

namespace Database\Seeders;

use App\Models\PatientGuide;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Quelques guides FICTIFS pour voir la bibliothèque. Leurs PDF ne contiennent aucune consigne médicale.
 * Effacés par « php artisan app:remove-demo ».
 */
class DemoGuideSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $guides = [
            [null, 'Hospitalisation', 'Les papiers à apporter', 'الوثائق المطلوبة'],
            [null, 'Formulaire', 'Demande de dossier médical', 'طلب الملف الطبي'],
            ['cardiologie', 'Préparer un examen', 'Préparer une épreuve d’effort', 'التحضير لاختبار الجهد'],
            ['chirurgie-generale', 'Après une intervention', 'Retour à domicile après une opération', 'العودة إلى المنزل بعد العملية'],
            ['hematologie', 'Mieux vivre avec sa maladie', 'Vivre avec une anémie', 'التعايش مع فقر الدم'],
        ];

        foreach ($guides as [$slug, $type, $title, $titleArabic]) {
            $service = $slug === null ? null : Service::firstWhere('slug', $slug);

            if ($slug !== null && $service === null) {
                continue;
            }

            $title = DemoSeeder::MARKER.' '.$title;

            if (PatientGuide::where('title', $title)->exists()) {
                continue;
            }

            $path = 'guides/exemple-'.Str::random(20).'.pdf';
            Storage::disk('public')->put($path, $this->pdf());

            PatientGuide::create([
                'service_id' => $service?->id, 'type' => $type, 'title' => $title, 'title_ar' => DemoSeeder::MARKER_AR.' '.$titleArabic,
                'description' => 'Document fictif, sans aucune consigne médicale.', 'file' => $path,
            ]);
        }
    }

    /**
     * Un PDF d’une page qui annonce seulement qu’il s’agit d’un exemple.
     */
    private function pdf(): string
    {
        $stream = 'BT /F1 22 Tf 60 760 Td (DOCUMENT EXEMPLE - sans valeur medicale) Tj ET';
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
