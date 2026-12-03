<?php

namespace Database\Seeders;

/**
 * Démonstration du service de chirurgie générale : données FICTIVES.
 * Le personnel déjà saisi et le chef de service en place sont conservés.
 */
class DemoGeneralSurgerySeeder extends DemoServiceSeeder
{
    protected function slug(): string
    {
        return 'chirurgie-generale';
    }

    protected function content(): array
    {
        $fasting = 'Restez à jeun (ni manger, ni boire, ni fumer) à partir de minuit la veille. Apportez vos examens et la liste de vos traitements.';

        return [
            'presentation' => [
                'phone' => config('hopital.phone').' (poste 300)',
                'email' => 'chirurgie.exemple@example.com',
                'beds' => 60,
                'location' => 'Pavillon A, 1er et 2e étages',
                'location_ar' => 'الجناح أ، الطابقان الأول والثاني',
                'consultation_hours' => 'Du dimanche au jeudi, de 8 h à 13 h, sur rendez-vous ; urgences jour et nuit',
                'consultation_hours_ar' => 'من الأحد إلى الخميس، من 8:00 إلى 13:00، بموعد مسبق؛ الاستعجالات ليلاً ونهاراً',
                'description' => 'Le service de chirurgie générale prend en charge les maladies de l’appareil digestif, de la paroi abdominale et de la glande thyroïde qui nécessitent une intervention. Il assure les consultations, les opérations programmées et urgentes, l’hospitalisation et le suivi après l’intervention. La chirurgie par cœlioscopie est pratiquée chaque fois que c’est possible.',
                'description_ar' => 'تتكفل مصلحة الجراحة العامة بأمراض الجهاز الهضمي وجدار البطن والغدة الدرقية التي تستدعي تدخلاً جراحياً. وتضمن الفحوصات والعمليات المبرمجة والاستعجالية والاستشفاء والمتابعة بعد العملية. وتمارس الجراحة بالمنظار كلما أمكن ذلك.',
                'missions' => "Chirurgie digestive, de la paroi et de la thyroïde, programmée et urgente.\nGarde chirurgicale jour et nuit.\nChirurgie par cœlioscopie.\nFormation des étudiants en médecine et des résidents en chirurgie.\nRecherche clinique.",
                'missions_ar' => "الجراحة الهضمية وجراحة الجدار والغدة الدرقية، المبرمجة والاستعجالية.\nالمناوبة الجراحية ليلاً ونهاراً.\nالجراحة بالمنظار.\nتكوين طلبة الطب والأطباء المقيمين في الجراحة.\nالبحث السريري.",
            ],
            'units' => [
                'Consultation de chirurgie' => ['consultation', 'Examen des patients orientés, décision opératoire, consultation d’anesthésie et suivi après l’intervention.', 'فحص المرضى الموجهين، قرار العملية، فحص التخدير والمتابعة بعدها.', '310'],
                'Hospitalisation hommes' => ['men', 'Vingt-huit lits. Préparation et surveillance des patients avant et après l’intervention.', 'ثمانية وعشرون سريراً. تحضير المرضى ومراقبتهم قبل العملية وبعدها.', '320'],
                'Hospitalisation femmes' => ['women', 'Vingt-quatre lits. Préparation et surveillance des patientes avant et après l’intervention.', 'أربعة وعشرون سريراً. تحضير المريضات ومراقبتهن قبل العملية وبعدها.', '325'],
                'Bloc opératoire' => ['theatre', 'Trois salles d’opération, dont une équipée pour la cœlioscopie, et une salle de réveil.', 'ثلاث قاعات عمليات، منها قاعة مجهزة للجراحة بالمنظار، وقاعة إنعاش.', '330'],
                'Urgences chirurgicales' => ['emergency', 'Avis et interventions urgentes jour et nuit : appendicite, occlusion, péritonite, plaies et traumatismes de l’abdomen.', 'الرأي والتدخلات الاستعجالية ليلاً ونهاراً: الزائدة الدودية، الانسداد المعوي، التهاب الصفاق، جروح البطن ورضوضه.', '340'],
            ],
            'staff' => [
                ['chief', 'Pr', 'Abdelkader', 'Benmansour', 'Médical', 'Professeur', 'theatre'],
                ['consultation', 'Pr', 'Mourad', 'Kherbouche', 'Médical', 'Maître de conférences A', 'consultation'],
                ['emergency', 'Dr', 'Nabil', 'Djebbar', 'Médical', 'Maître de conférences B', 'emergency'],
                ['men', 'Dr', 'Farid', 'Benaissa', 'Médical', 'Maître assistant', 'men'],
                ['women', 'Dr', 'Hayat', 'Mokhtari', 'Médical', 'Maître assistant', 'women'],
                ['theatre', 'Dr', 'Redouane', 'Taleb', 'Médical', 'Maître assistant', 'theatre'],
                [null, 'Dr', 'Meriem', 'Bouchikhi', 'Médical', 'Praticien spécialiste', 'emergency'],
                [null, 'Dr', 'Ilyes', 'Ghomari', 'Médical', 'Praticien spécialiste', 'men'],
                [null, 'Dr', 'Sarah', 'Benyahia', 'Médical', 'Résident', 'women'],
                [null, 'Dr', 'Anis', 'Merad', 'Médical', 'Résident', 'emergency'],
                [null, 'Dr', 'Nesrine', 'Allal', 'Médical', 'Résident', 'theatre'],
                [null, 'Dr', 'Youcef', 'Brahimi', 'Médical', 'Résident', 'men'],
                [null, null, 'Zoubida', 'Belhadj', 'Paramédical', 'Surveillant médical chef', null],
                [null, null, 'Abdelhak', 'Sebbagh', 'Paramédical', 'Infirmier anesthésiste', 'theatre'],
                [null, null, 'Nassima', 'Hadjadj', 'Paramédical', 'Instrumentiste', 'theatre'],
                [null, null, 'Djamel', 'Kerroum', 'Paramédical', 'Infirmier de santé publique', 'men'],
                [null, null, 'Wassila', 'Benali', 'Paramédical', 'Infirmier de santé publique', 'women'],
                [null, null, 'Rafik', 'Mostefaoui', 'Paramédical', 'Infirmier de santé publique', 'emergency'],
                [null, null, 'Houria', 'Bensaid', 'Paramédical', 'Aide-soignant', 'women'],
                [null, null, 'Lamia', 'Chaib', 'Autre', 'Secrétaire médicale', 'consultation'],
                [null, null, 'Kamel', 'Ziani', 'Autre', 'Brancardier', 'theatre'],
                [null, null, 'Sid Ahmed', 'Boukli', 'Autre', 'Agent de service', null],
            ],
            'acts' => [
                'update' => [
                    'Consultation de chirurgie générale' => ['Examen, explication de l’intervention proposée et programmation de l’opération.', null],
                    'Appendicectomie' => ['Ablation de l’appendice, le plus souvent par cœlioscopie. Hospitalisation de 1 à 3 jours.', $fasting],
                    'Cholécystectomie (ablation de la vésicule biliaire)' => ['Ablation de la vésicule par cœlioscopie, pour des calculs qui provoquent des douleurs ou des complications. Hospitalisation de 1 à 2 jours.', $fasting],
                    'Cure de hernie' => ['Réparation d’une hernie de l’aine ou de l’ombilic, souvent avec pose d’une prothèse.', $fasting],
                    'Thyroïdectomie' => ['Ablation de tout ou partie de la glande thyroïde. Hospitalisation de 2 à 3 jours.', $fasting.' Apportez vos derniers bilans thyroïdiens.'],
                    'Pansements et suivi après l’intervention' => ['Soins de la cicatrice, ablation des fils et contrôle de la guérison.', 'Apportez votre compte rendu opératoire et vos ordonnances de sortie.'],
                ],
                'create' => [
                    ['Consultation d’anesthésie', 'فحص التخدير', 'consultation', 'Rendez-vous obligatoire avant toute opération programmée, pour préparer l’anesthésie.', 'Apportez vos analyses de sang, la liste de vos médicaments et vos éventuels examens cardiaques.'],
                    ['Cure d’éventration', 'علاج الفتق البطني بعد العملية', 'theatre', 'Réparation de la paroi de l’abdomen après une ancienne cicatrice.', $fasting],
                    ['Chirurgie du côlon', 'جراحة القولون', 'theatre', 'Ablation d’une partie du côlon, par cœlioscopie ou par voie ouverte, après décision en réunion de concertation.', 'Une préparation particulière vous sera expliquée en consultation.'],
                    ['Prise en charge des urgences abdominales', 'التكفل بالاستعجالات البطنية', 'emergency', 'Examen, bilan et intervention si nécessaire, jour et nuit.', null],
                ],
            ],
            'works' => [
                ['Cholécystectomie cœlioscopique en ambulatoire : faisabilité et satisfaction', 'Recherche', 'En cours', 0, 'theatre', 'Étude prospective sur la sortie le jour même après l’ablation de la vésicule.'],
                ['Réhabilitation améliorée après chirurgie colorectale', 'Projet', 'En cours', 0, 'men', 'Lever précoce, alimentation rapide et réduction des morphiniques pour raccourcir l’hospitalisation.'],
                ['Les occlusions intestinales de l’adulte : étude de 150 cas', 'Thèse', 'Terminé', 1, 'emergency', 'Thèse de doctorat en sciences médicales.'],
                ['Check-list de sécurité au bloc opératoire', 'Projet', 'Terminé', 2, 'theatre', 'Mise en place et évaluation de la check-list avant chaque intervention.'],
            ],
            'publications' => [
                ['Cholécystectomie par cœlioscopie : résultats de 500 interventions', 'A. Benmansour, R. Taleb, N. Allal', 'Revue de démonstration en chirurgie', 1],
                ['Hernies de l’aine : prothèse ou suture ? Expérience d’un service universitaire', 'M. Kherbouche, F. Benaissa, Y. Brahimi', 'Revue de démonstration en chirurgie', 1],
                ['Prise en charge des péritonites appendiculaires de l’adulte', 'N. Djebbar, M. Bouchikhi, A. Merad', 'Cahiers de démonstration médicale', 2],
                ['Complications de la thyroïdectomie totale : étude rétrospective', 'H. Mokhtari, S. Benyahia, A. Benmansour', 'Cahiers de démonstration médicale', 3],
            ],
            'banner' => 'images/card-recrutement.jpg',
            'gallery' => [
                ['images/card-recrutement.jpg', 'Une intervention au bloc opératoire', 'تدخل في قاعة العمليات'],
                ['images/card-hospitalisation.jpg', 'Chambre d’hospitalisation', 'غرفة الاستشفاء'],
                ['images/card-service.jpg', 'Couloir du service', 'رواق المصلحة'],
            ],
        ];
    }
}
