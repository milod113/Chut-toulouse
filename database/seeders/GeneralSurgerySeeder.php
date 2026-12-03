<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class GeneralSurgerySeeder extends Seeder
{
    /**
     * Trame de départ pour la chirurgie générale, à valider par le chef de service.
     * Aucun nom, travail ni publication : ces informations ne doivent pas être inventées.
     * Ce qui a déjà été saisi n’est jamais écrasé.
     */
    public function run(): void
    {
        $service = Service::firstWhere('slug', 'chirurgie-generale');

        if ($service === null) {
            return;
        }

        $this->seedPresentation($service);
        $this->seedUnitsAndActs($service);
    }

    private function seedPresentation(Service $service): void
    {
        $defaults = [
            'description' => 'Pour tout renseignement sur ce service, contactez le standard du CHU.',
            'description_ar' => 'للاستفسار حول هذه المصلحة، اتصلوا بالهاتف المركزي للمركز.',
        ];

        $texts = [
            'description' => 'Le service de chirurgie générale prend en charge les affections qui nécessitent une intervention, notamment de l’appareil digestif et de la paroi abdominale. Il assure les consultations, l’hospitalisation et le suivi après l’opération.',
            'description_ar' => 'تتكفل مصلحة الجراحة العامة بالأمراض التي تستدعي تدخلاً جراحياً، خاصة أمراض الجهاز الهضمي وجدار البطن. وتضمن الفحوصات والاستشفاء والمتابعة بعد العملية.',
            'missions' => "Soins chirurgicaux programmés et urgents.\nFormation des étudiants et des résidents.\nRecherche clinique.",
            'missions_ar' => "العلاج الجراحي المبرمج والاستعجالي.\nتكوين الطلبة والأطباء المقيمين.\nالبحث السريري.",
        ];

        foreach ($texts as $field => $text) {
            if (blank($service->$field) || $service->$field === ($defaults[$field] ?? null)) {
                $service->$field = $text;
            }
        }

        $service->save();
    }

    private function seedUnitsAndActs(Service $service): void
    {
        if ($service->units()->doesntExist()) {
            foreach ($this->units() as $order => $unit) {
                $service->units()->create([...$unit, 'sort_order' => $order + 1]);
            }
        }

        if ($service->acts()->doesntExist()) {
            $units = $service->units()->pluck('id', 'name');

            foreach ($this->acts() as [$unit, $act]) {
                $service->acts()->create([...$act, 'unit_id' => $units[$unit] ?? null]);
            }
        }
    }

    /**
     * @return list<array{name: string, name_ar: string, description: string, description_ar: string}>
     */
    private function units(): array
    {
        return [
            [
                'name' => 'Consultation de chirurgie',
                'name_ar' => 'وحدة الفحوصات الجراحية',
                'description' => 'Examen des patients orientés, décision opératoire et suivi après l’intervention.',
                'description_ar' => 'فحص المرضى الموجهين، اتخاذ قرار العملية والمتابعة بعدها.',
            ],
            [
                'name' => 'Hospitalisation hommes',
                'name_ar' => 'وحدة استشفاء الرجال',
                'description' => 'Préparation et surveillance des patients avant et après l’intervention.',
                'description_ar' => 'تحضير المرضى ومراقبتهم قبل العملية وبعدها.',
            ],
            [
                'name' => 'Hospitalisation femmes',
                'name_ar' => 'وحدة استشفاء النساء',
                'description' => 'Préparation et surveillance des patientes avant et après l’intervention.',
                'description_ar' => 'تحضير المريضات ومراقبتهن قبل العملية وبعدها.',
            ],
            [
                'name' => 'Bloc opératoire',
                'name_ar' => 'قاعة العمليات',
                'description' => 'Réalisation des interventions programmées.',
                'description_ar' => 'إجراء العمليات المبرمجة.',
            ],
            [
                'name' => 'Urgences chirurgicales',
                'name_ar' => 'وحدة الاستعجالات الجراحية',
                'description' => 'Prise en charge des situations qui nécessitent un avis ou un geste chirurgical sans délai.',
                'description_ar' => 'التكفل بالحالات التي تستدعي رأياً أو تدخلاً جراحياً دون تأخير.',
            ],
        ];
    }

    /**
     * @return list<array{string, array<string, string>}>
     */
    private function acts(): array
    {
        $preparation = 'Suivez les consignes données par le service, notamment pour le jeûne et vos traitements habituels.';
        $preparationArabic = 'اتبع تعليمات المصلحة، خاصة فيما يتعلق بالصيام وأدويتك المعتادة.';

        $operation = fn (string $name, string $nameArabic): array => [
            'Bloc opératoire',
            ['name' => $name, 'name_ar' => $nameArabic, 'preparation' => $preparation, 'preparation_ar' => $preparationArabic],
        ];

        return [
            ['Consultation de chirurgie', [
                'name' => 'Consultation de chirurgie générale',
                'name_ar' => 'فحص في الجراحة العامة',
                'preparation' => 'Apportez la lettre d’orientation de votre médecin, vos ordonnances et vos résultats d’examens.',
                'preparation_ar' => 'أحضر رسالة التوجيه من طبيبك ووصفاتك ونتائج فحوصاتك.',
            ]],
            $operation('Appendicectomie', 'استئصال الزائدة الدودية'),
            $operation('Cholécystectomie (ablation de la vésicule biliaire)', 'استئصال المرارة'),
            $operation('Cure de hernie', 'علاج الفتق'),
            $operation('Thyroïdectomie', 'استئصال الغدة الدرقية'),
            ['Consultation de chirurgie', [
                'name' => 'Pansements et suivi après l’intervention',
                'name_ar' => 'تغيير الضمادات والمتابعة بعد العملية',
            ]],
        ];
    }
}
