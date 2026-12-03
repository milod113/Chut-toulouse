<?php

namespace Database\Seeders;

/**
 * Démonstration du service de médecine physique et de réadaptation : données FICTIVES.
 */
class DemoRehabilitationSeeder extends DemoServiceSeeder
{
    protected function slug(): string
    {
        return 'medecine-physique-et-readaptation';
    }

    protected function content(): array
    {
        return [
            'presentation' => [
                'phone' => config('hopital.phone').' (poste 500)',
                'email' => 'readaptation.exemple@example.com',
                'beds' => 24,
                'location' => 'Pavillon D, rez-de-chaussée (accès de plain-pied)',
                'location_ar' => 'الجناح د، الطابق الأرضي (مدخل بدون درج)',
                'consultation_hours' => 'Du dimanche au jeudi, de 8 h à 15 h, sur rendez-vous',
                'consultation_hours_ar' => 'من الأحد إلى الخميس، من 8:00 إلى 15:00، بموعد مسبق',
                'description' => 'Le service de médecine physique et de réadaptation aide les patients à retrouver leur autonomie après un accident vasculaire cérébral, un traumatisme, une opération ou au cours d’une maladie neurologique ou rhumatologique. Médecins, kinésithérapeutes, ergothérapeutes, orthophonistes et psychologue travaillent ensemble autour d’un programme adapté à chaque personne.',
                'description_ar' => 'تساعد مصلحة الطب الفيزيائي وإعادة التأهيل المرضى على استعادة استقلاليتهم بعد جلطة دماغية أو إصابة أو عملية جراحية أو أثناء مرض عصبي أو روماتيزمي. يعمل الأطباء وأخصائيو العلاج الطبيعي والعلاج الوظيفي وتقويم النطق والأخصائي النفسي معاً حول برنامج يلائم كل شخص.',
                'missions' => "Rééducation après un accident vasculaire cérébral, un traumatisme ou une opération.\nPrise en charge du handicap moteur de l’enfant et de l’adulte.\nAppareillage et aides techniques.\nPréparation du retour à domicile avec la famille.\nFormation des étudiants et des résidents.",
                'missions_ar' => "إعادة التأهيل بعد الجلطة الدماغية أو الإصابة أو العملية.\nالتكفل بالإعاقة الحركية لدى الطفل والبالغ.\nالأجهزة التقويمية والوسائل المساعدة.\nتحضير العودة إلى المنزل مع العائلة.\nتكوين الطلبة والأطباء المقيمين.",
            ],
            'units' => [
                'Consultation de médecine physique' => ['consultation', 'Évaluation des capacités, prescription de la rééducation et suivi.', 'تقييم القدرات ووصف إعادة التأهيل والمتابعة.', '510'],
                'Kinésithérapie' => ['physio', 'Salle de rééducation motrice, balnéothérapie et rééducation respiratoire.', 'قاعة التأهيل الحركي والعلاج المائي والتأهيل التنفسي.', '520'],
                'Ergothérapie et orthophonie' => ['occupational', 'Gestes de la vie quotidienne, langage et déglutition.', 'حركات الحياة اليومية والنطق والبلع.', '530'],
                'Appareillage' => ['orthotics', 'Orthèses, prothèses, fauteuils roulants et aides à la marche.', 'الأجهزة التقويمية والأطراف الاصطناعية والكراسي المتحركة ووسائل المشي.', '540'],
                'Hospitalisation' => ['ward', 'Séjours de rééducation intensive avec soins infirmiers.', 'إقامات للتأهيل المكثف مع العلاج التمريضي.', '550'],
            ],
            'staff' => [
                ['chief', 'Pr', 'Smaïl', 'Benachenhou', 'Médical', 'Professeur', 'consultation'],
                ['consultation', 'Dr', 'Nadjet', 'Baba Ahmed', 'Médical', 'Maître de conférences A', 'consultation'],
                ['ward', 'Dr', 'Réda', 'Tabet', 'Médical', 'Maître assistant', 'ward'],
                ['orthotics', 'Dr', 'Sihem', 'Kazi Aoual', 'Médical', 'Praticien spécialiste', 'orthotics'],
                [null, 'Dr', 'Mehdi', 'Bensenouci', 'Médical', 'Résident', 'ward'],
                [null, 'Dr', 'Ikram', 'Hadj Slimane', 'Médical', 'Résident', 'consultation'],
                [null, null, 'Rabéa', 'Benkalfat', 'Paramédical', 'Surveillant médical chef', null],
                ['physio', null, 'Salim', 'Dali Youcef', 'Paramédical', 'Kinésithérapeute', 'physio'],
                [null, null, 'Hanane', 'Berrahou', 'Paramédical', 'Kinésithérapeute', 'physio'],
                [null, null, 'Toufik', 'Zemmour', 'Paramédical', 'Kinésithérapeute', 'physio'],
                ['occupational', null, 'Nabila', 'Sari', 'Paramédical', 'Ergothérapeute', 'occupational'],
                [null, null, 'Amira', 'Ghezlaoui', 'Paramédical', 'Orthophoniste', 'occupational'],
                [null, null, 'Boumediene', 'Kherroubi', 'Paramédical', 'Orthoprothésiste', 'orthotics'],
                [null, null, 'Leïla', 'Benmoussa', 'Paramédical', 'Infirmier de santé publique', 'ward'],
                [null, null, 'Djamila', 'Tchouar', 'Paramédical', 'Aide-soignant', 'ward'],
                [null, null, 'Karima', 'Hassaine', 'Autre', 'Psychologue', 'ward'],
                [null, null, 'Wahiba', 'Bendi Djelloul', 'Autre', 'Assistant social', 'consultation'],
                [null, null, 'Mustapha', 'Chiali', 'Autre', 'Secrétaire médicale', 'consultation'],
            ],
            'acts' => [
                'update' => [
                    'Consultation de médecine physique et de réadaptation' => ['Évaluation de la marche, de la force et de l’autonomie, puis élaboration d’un programme.', 'Apportez vos comptes rendus, vos radiographies et vos appareillages actuels.'],
                    'Rééducation motrice' => ['Exercices guidés pour retrouver la force, l’équilibre et la marche.', 'Portez une tenue souple et des chaussures fermées.'],
                    'Rééducation respiratoire' => ['Techniques pour mieux respirer et évacuer les sécrétions.', null],
                    'Ergothérapie' => ['Entraînement aux gestes quotidiens : s’habiller, manger, se laver, écrire.', null],
                    'Rééducation du langage et de la déglutition' => ['Séances d’orthophonie pour les troubles de la parole et pour avaler sans fausse route.', 'Venez avec vos lunettes et vos appareils auditifs si vous en portez.'],
                    'Appareillage sur mesure' => ['Prise de mesures, fabrication et réglage d’orthèses ou de prothèses.', 'Apportez la prescription médicale et vos anciens appareils.'],
                ],
                'create' => [
                    ['Balnéothérapie', 'العلاج المائي', 'physio', 'Rééducation dans l’eau chaude, qui soulage le poids du corps.', 'Apportez un maillot de bain et une serviette. Signalez toute plaie ou infection de la peau.'],
                    ['Injection de toxine botulique', 'حقن توكسين البوتولينيوم', 'consultation', 'Traitement de la raideur des muscles (spasticité) après une atteinte neurologique.', 'Signalez vos traitements anticoagulants.'],
                    ['Éducation à l’usage du fauteuil roulant', 'التدرب على استعمال الكرسي المتحرك', 'orthotics', 'Choix, réglage et apprentissage des déplacements et des transferts.', null],
                ],
            ],
            'works' => [
                ['Récupération de la marche après un accident vasculaire cérébral', 'Recherche', 'En cours', 0, 'ward', 'Suivi de la marche à trois et six mois chez les patients hospitalisés.'],
                ['Programme d’exercices à domicile pour la lombalgie', 'Projet', 'En cours', 0, 'physio', 'Fiches illustrées et suivi par téléphone.'],
                ['Qualité de vie après amputation du membre inférieur', 'Thèse', 'Terminé', 1, 'orthotics', 'Thèse de doctorat en sciences médicales.'],
                ['Ouverture de l’atelier d’ergothérapie', 'Projet', 'Terminé', 2, 'occupational', 'Aménagement d’une cuisine et d’une salle de bains d’entraînement.'],
            ],
            'publications' => [
                ['Rééducation précoce après accident vasculaire cérébral : étude prospective', 'S. Benachenhou, R. Tabet, M. Bensenouci', 'Revue de démonstration en réadaptation', 1],
                ['Spasticité : place de la toxine botulique', 'N. Baba Ahmed, S. Benachenhou', 'Revue de démonstration en réadaptation', 1],
                ['Appareillage de l’amputé : délais et satisfaction', 'S. Kazi Aoual, I. Hadj Slimane', 'Cahiers de démonstration médicale', 2],
                ['La lombalgie chronique en consultation de réadaptation', 'R. Tabet, N. Baba Ahmed', 'Cahiers de démonstration médicale', 3],
            ],
            'banner' => 'images/card-service.jpg',
            'gallery' => [
                ['images/card-service.jpg', 'Couloir du service', 'رواق المصلحة'],
                ['images/card-hospitalisation.jpg', 'Chambre d’hospitalisation', 'غرفة الاستشفاء'],
                ['images/card-recrutement.jpg', 'L’équipe soignante au travail', 'الفريق الطبي أثناء العمل'],
            ],
        ];
    }
}
