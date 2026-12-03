<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceStarterSeeder extends Seeder
{
    private const DEFAULT_DESCRIPTION = 'Pour tout renseignement sur ce service, contactez le standard du CHU.';

    private const DEFAULT_DESCRIPTION_AR = 'للاستفسار حول هذه المصلحة، اتصلوا بالهاتف المركزي للمركز.';

    /**
     * Trame de départ des services, à valider par chaque chef de service.
     * Aucun nom, travail ni publication. Ce qui a déjà été saisi n’est jamais écrasé.
     * La chirurgie générale a son propre seeder.
     */
    public function run(): void
    {
        foreach ($this->services() as $slug => $content) {
            $service = Service::firstWhere('slug', $slug);

            if ($service === null) {
                continue;
            }

            $this->seedPresentation($service, $content);
            $this->seedUnitsAndActs($service, $content['units']);
        }
    }

    /**
     * @param  array{description: array{string, string}, missions: array{string, string}}  $content
     */
    private function seedPresentation(Service $service, array $content): void
    {
        $texts = [
            'description' => $content['description'][0],
            'description_ar' => $content['description'][1],
            'missions' => $content['missions'][0],
            'missions_ar' => $content['missions'][1],
        ];

        foreach ($texts as $field => $text) {
            if (blank($service->$field) || in_array($service->$field, [self::DEFAULT_DESCRIPTION, self::DEFAULT_DESCRIPTION_AR], true)) {
                $service->$field = $text;
            }
        }

        $service->save();
    }

    /**
     * @param  list<array{string, string, list<array{string, string}>}>  $units
     */
    private function seedUnitsAndActs(Service $service, array $units): void
    {
        if ($service->units()->exists() || $service->acts()->exists()) {
            return;
        }

        foreach ($units as $order => [$name, $nameArabic, $acts]) {
            $unit = $service->units()->create(['name' => $name, 'name_ar' => $nameArabic, 'sort_order' => $order + 1]);

            foreach ($acts as [$act, $actArabic]) {
                $service->acts()->create([
                    'unit_id' => $unit->id,
                    'name' => $act,
                    'name_ar' => $actArabic,
                    'preparation' => 'Apportez la lettre d’orientation de votre médecin, vos ordonnances et vos résultats d’examens.',
                    'preparation_ar' => 'أحضر رسالة التوجيه من طبيبك ووصفاتك ونتائج فحوصاتك.',
                ]);
            }
        }
    }

    /**
     * Chaque unité : nom, nom arabe, actes (nom, nom arabe).
     *
     * @return array<string, array{description: array{string, string}, missions: array{string, string}, units: list<array{string, string, list<array{string, string}>}>}>
     */
    private function services(): array
    {
        $training = "\nFormation des étudiants et des résidents.\nRecherche clinique.";
        $trainingArabic = "\nتكوين الطلبة والأطباء المقيمين.\nالبحث السريري.";

        return [
            'oncologie-medicale' => [
                'description' => [
                    'Le service d’oncologie médicale prend en charge les patients atteints d’un cancer : consultations, traitements médicaux et suivi.',
                    'تتكفل مصلحة طب الأورام بمرضى السرطان: الفحوصات والعلاج الطبي والمتابعة.',
                ],
                'missions' => ['Diagnostic et traitement médical des cancers.'.$training, 'تشخيص السرطانات وعلاجها الطبي.'.$trainingArabic],
                'units' => [
                    ['Consultation d’oncologie', 'وحدة فحوصات الأورام', [['Consultation d’oncologie médicale', 'فحص في طب الأورام']]],
                    ['Hôpital de jour', 'مستشفى النهار', [['Séance de chimiothérapie', 'حصة العلاج الكيميائي']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', [['Suivi pendant le traitement', 'المتابعة أثناء العلاج']]],
                ],
            ],
            'hematologie' => [
                'description' => [
                    'Le service d’hématologie prend en charge les maladies du sang, de la moelle osseuse et des ganglions : anémies, troubles de la coagulation, leucémies et lymphomes.',
                    'تتكفل مصلحة أمراض الدم بأمراض الدم ونخاع العظم والعقد اللمفاوية: فقر الدم، اضطرابات التخثر، ابيضاض الدم والأورام اللمفاوية.',
                ],
                'missions' => ['Diagnostic et traitement des maladies du sang.'.$training, 'تشخيص أمراض الدم وعلاجها.'.$trainingArabic],
                'units' => [
                    ['Consultation d’hématologie', 'وحدة فحوصات أمراض الدم', [['Consultation d’hématologie', 'فحص أمراض الدم']]],
                    ['Hôpital de jour', 'مستشفى النهار', [['Transfusion sanguine', 'نقل الدم'], ['Séance de chimiothérapie', 'حصة العلاج الكيميائي']]],
                    ['Laboratoire d’hématologie', 'مخبر أمراض الدم', [['Hémogramme (numération de la formule sanguine)', 'تعداد خلايا الدم'], ['Myélogramme', 'فحص نخاع العظم']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'medecine-physique-et-readaptation' => [
                'description' => [
                    'Le service de médecine physique et de réadaptation aide les patients à retrouver leurs capacités et leur autonomie après un accident, une maladie ou une opération.',
                    'تساعد مصلحة الطب الفيزيائي وإعادة التأهيل المرضى على استعادة قدراتهم واستقلاليتهم بعد حادث أو مرض أو عملية.',
                ],
                'missions' => ['Rééducation et réadaptation des patients.'.$training, 'إعادة تأهيل المرضى وإدماجهم.'.$trainingArabic],
                'units' => [
                    ['Consultation de médecine physique', 'وحدة فحوصات الطب الفيزيائي', [['Consultation de médecine physique et de réadaptation', 'فحص الطب الفيزيائي وإعادة التأهيل']]],
                    ['Kinésithérapie', 'وحدة العلاج الطبيعي', [['Rééducation motrice', 'التأهيل الحركي'], ['Rééducation respiratoire', 'التأهيل التنفسي']]],
                    ['Ergothérapie et orthophonie', 'وحدة العلاج الوظيفي وتقويم النطق', [['Ergothérapie', 'العلاج الوظيفي'], ['Rééducation du langage et de la déglutition', 'تأهيل النطق والبلع']]],
                    ['Appareillage', 'وحدة الأجهزة التقويمية', [['Appareillage sur mesure', 'الأجهزة المصنوعة حسب المقاس']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'cardiologie' => [
                'description' => [
                    'Le service de cardiologie prend en charge les maladies du cœur et des vaisseaux, en consultation, aux urgences et en hospitalisation.',
                    'تتكفل مصلحة أمراض القلب بأمراض القلب والأوعية الدموية في الفحوصات والاستعجالات والاستشفاء.',
                ],
                'missions' => ['Soins des maladies cardiovasculaires.'.$training, 'علاج أمراض القلب والأوعية.'.$trainingArabic],
                'units' => [
                    ['Consultation de cardiologie', 'وحدة فحوصات القلب', [['Consultation de cardiologie', 'فحص أمراض القلب'], ['Électrocardiogramme', 'تخطيط القلب']]],
                    ['Explorations fonctionnelles', 'وحدة الاستكشافات الوظيفية', [['Échocardiographie', 'تخطيط صدى القلب'], ['Holter rythmique', 'تسجيل نظم القلب (هولتر)']]],
                    ['Soins intensifs cardiologiques', 'وحدة العناية المركزة للقلب', []],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'neurochirurgie' => [
                'description' => [
                    'Le service de neurochirurgie prend en charge les affections du cerveau, de la moelle épinière et des nerfs qui nécessitent un avis ou une intervention chirurgicale.',
                    'تتكفل مصلحة جراحة الأعصاب بأمراض الدماغ والنخاع الشوكي والأعصاب التي تستدعي رأياً أو تدخلاً جراحياً.',
                ],
                'missions' => ['Chirurgie programmée et urgente du système nerveux.'.$training, 'الجراحة المبرمجة والاستعجالية للجهاز العصبي.'.$trainingArabic],
                'units' => [
                    ['Consultation de neurochirurgie', 'وحدة فحوصات جراحة الأعصاب', [['Consultation de neurochirurgie', 'فحص جراحة الأعصاب']]],
                    ['Bloc opératoire', 'قاعة العمليات', [['Chirurgie de la hernie discale', 'جراحة الانزلاق الغضروفي']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'dermatologie' => [
                'description' => [
                    'Le service de dermatologie prend en charge les maladies de la peau, des cheveux et des ongles.',
                    'تتكفل مصلحة الأمراض الجلدية بأمراض الجلد والشعر والأظافر.',
                ],
                'missions' => ['Diagnostic et traitement des maladies de la peau.'.$training, 'تشخيص الأمراض الجلدية وعلاجها.'.$trainingArabic],
                'units' => [
                    ['Consultation de dermatologie', 'وحدة فحوصات الأمراض الجلدية', [['Consultation de dermatologie', 'فحص الأمراض الجلدية']]],
                    ['Petits actes', 'وحدة الأعمال الصغرى', [['Biopsie cutanée', 'خزعة جلدية']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'gastro-enterologie' => [
                'description' => [
                    'Le service de gastro-entérologie prend en charge les maladies de l’appareil digestif et du foie.',
                    'تتكفل مصلحة أمراض الجهاز الهضمي بأمراض الجهاز الهضمي والكبد.',
                ],
                'missions' => ['Soins des maladies digestives et hépatiques.'.$training, 'علاج أمراض الجهاز الهضمي والكبد.'.$trainingArabic],
                'units' => [
                    ['Consultation de gastro-entérologie', 'وحدة فحوصات الجهاز الهضمي', [['Consultation de gastro-entérologie', 'فحص الجهاز الهضمي']]],
                    ['Endoscopie digestive', 'وحدة التنظير الهضمي', [['Fibroscopie digestive haute', 'تنظير الجهاز الهضمي العلوي'], ['Coloscopie', 'تنظير القولون']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'pneumo-phtisiologie' => [
                'description' => [
                    'Le service de pneumo-phtisiologie prend en charge les maladies respiratoires, dont la tuberculose.',
                    'تتكفل مصلحة الأمراض الصدرية والسل بأمراض الجهاز التنفسي، ومنها السل.',
                ],
                'missions' => ['Soins des maladies respiratoires.'.$training, 'علاج الأمراض التنفسية.'.$trainingArabic],
                'units' => [
                    ['Consultation de pneumologie', 'وحدة فحوصات الأمراض الصدرية', [['Consultation de pneumologie', 'فحص الأمراض الصدرية']]],
                    ['Explorations respiratoires', 'وحدة الاستكشافات التنفسية', [['Spirométrie', 'قياس التنفس'], ['Fibroscopie bronchique', 'تنظير القصبات']]],
                    ['Hospitalisation', 'وحدة الاستشفاء', []],
                ],
            ],
            'gynecologie-obstetrique' => [
                'description' => [
                    'Le service de gynécologie-obstétrique assure le suivi des grossesses, les accouchements et les soins gynécologiques.',
                    'تضمن مصلحة أمراض النساء والتوليد متابعة الحمل والولادات والعلاج النسوي.',
                ],
                'missions' => ['Suivi de la grossesse, accouchement et soins gynécologiques.'.$training, 'متابعة الحمل والولادة وعلاج أمراض النساء.'.$trainingArabic],
                'units' => [
                    ['Consultation prénatale', 'وحدة الفحوصات قبل الولادة', [['Consultation de suivi de grossesse', 'فحص متابعة الحمل'], ['Échographie obstétricale', 'تخطيط صدى الحمل']]],
                    ['Consultation de gynécologie', 'وحدة فحوصات أمراض النساء', [['Consultation de gynécologie', 'فحص أمراض النساء']]],
                    ['Salle d’accouchement', 'قاعة الولادة', []],
                    ['Suites de couches', 'وحدة ما بعد الولادة', []],
                ],
            ],
            'imagerie-medicale' => [
                'description' => [
                    'Le service d’imagerie médicale réalise les examens radiologiques demandés par les médecins pour les patients hospitalisés et externes.',
                    'تنجز مصلحة التصوير الطبي الفحوصات الإشعاعية التي يطلبها الأطباء للمرضى المقيمين والخارجيين.',
                ],
                'missions' => ['Réalisation et interprétation des examens d’imagerie.'.$training, 'إنجاز فحوصات التصوير وقراءتها.'.$trainingArabic],
                'units' => [
                    ['Radiologie standard', 'وحدة الأشعة العادية', [['Radiographie', 'التصوير بالأشعة السينية']]],
                    ['Échographie', 'وحدة التصوير بالصدى', [['Échographie abdominale', 'تخطيط صدى البطن']]],
                    ['Scanner', 'وحدة السكانير', [['Scanner (tomodensitométrie)', 'التصوير المقطعي (سكانير)']]],
                ],
            ],
        ];
    }
}
