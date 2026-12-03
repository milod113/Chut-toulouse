<?php

namespace Database\Seeders;

use App\Models\Direction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DirectionSeeder extends Seeder
{
    /**
     * Trame de départ, à valider avec l’organigramme réel. Aucun nom de personne.
     * Une direction existante n’est jamais écrasée.
     */
    public function run(): void
    {
        $directions = [
            ['Direction générale', 'المديرية العامة', "Pilotage de l’établissement.\nCoordination des directions et des services.\nReprésentation de l’établissement.", "قيادة المؤسسة.\nالتنسيق بين المديريات والمصالح.\nتمثيل المؤسسة."],
            ['Direction des ressources humaines', 'مديرية الموارد البشرية', "Gestion des carrières et des effectifs.\nRecrutement.\nFormation du personnel.", "تسيير المسارات المهنية والتعداد.\nالتوظيف.\nتكوين المستخدمين."],
            ['Direction des finances et du contrôle', 'مديرية المالية والمراقبة', "Préparation et suivi du budget.\nComptabilité.\nContrôle de gestion.", "إعداد الميزانية ومتابعتها.\nالمحاسبة.\nمراقبة التسيير."],
            ['Direction des moyens matériels', 'مديرية الوسائل المادية', "Approvisionnement et stocks.\nÉquipements et maintenance.\nServices généraux.", "التموين وتسيير المخزون.\nالتجهيزات والصيانة.\nالمصالح العامة."],
            ['Direction des activités médicales et paramédicales', 'مديرية النشاطات الطبية وشبه الطبية', "Organisation des soins.\nCoordination des personnels médicaux et paramédicaux.\nQualité et hygiène.", "تنظيم العلاج.\nتنسيق المستخدمين الطبيين وشبه الطبيين.\nالجودة والنظافة."],
        ];

        foreach ($directions as $order => [$name, $nameArabic, $missions, $missionsArabic]) {
            Direction::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'name_ar' => $nameArabic,
                'sort_order' => $order + 1,
                'description' => 'Pour tout renseignement, contactez le standard du CHU.',
                'description_ar' => 'للاستفسار، اتصلوا بالهاتف المركزي للمركز.',
                'missions' => $missions,
                'missions_ar' => $missionsArabic,
            ]);
        }
    }
}
