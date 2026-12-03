<?php

namespace Database\Seeders;

/**
 * Démonstration du service d’hématologie : données FICTIVES.
 */
class DemoHematologySeeder extends DemoServiceSeeder
{
    protected function slug(): string
    {
        return 'hematologie';
    }

    protected function content(): array
    {
        return [
            'presentation' => [
                'phone' => config('hopital.phone').' (poste 400)',
                'email' => 'hematologie.exemple@example.com',
                'beds' => 28,
                'location' => 'Pavillon C, 1er étage',
                'location_ar' => 'الجناح ج، الطابق الأول',
                'consultation_hours' => 'Du dimanche au jeudi, de 8 h à 14 h, sur rendez-vous',
                'consultation_hours_ar' => 'من الأحد إلى الخميس، من 8:00 إلى 14:00، بموعد مسبق',
                'description' => 'Le service d’hématologie prend en charge les maladies du sang, de la moelle osseuse et des ganglions : anémies, troubles de la coagulation, hémophilie, leucémies, lymphomes et myélomes. Il assure les consultations, les traitements en hôpital de jour, l’hospitalisation et les analyses spécialisées de son laboratoire.',
                'description_ar' => 'تتكفل مصلحة أمراض الدم بأمراض الدم ونخاع العظم والعقد اللمفاوية: فقر الدم، اضطرابات التخثر، الناعور، ابيضاض الدم، الأورام اللمفاوية والورم النقوي. وتضمن الفحوصات والعلاج في مستشفى النهار والاستشفاء والتحاليل المتخصصة في مخبرها.',
                'missions' => "Diagnostic et traitement des maladies du sang.\nPrise en charge des urgences hématologiques.\nSuivi des patients hémophiles et drépanocytaires.\nFormation des étudiants et des résidents.\nRecherche clinique et biologique.",
                'missions_ar' => "تشخيص أمراض الدم وعلاجها.\nالتكفل باستعجالات أمراض الدم.\nمتابعة مرضى الناعور وفقر الدم المنجلي.\nتكوين الطلبة والأطباء المقيمين.\nالبحث السريري والبيولوجي.",
            ],
            'units' => [
                'Consultation d’hématologie' => ['consultation', 'Premières consultations, annonce du diagnostic et suivi des patients traités.', 'الفحوصات الأولى، الإعلان عن التشخيص ومتابعة المرضى المعالجين.', '410'],
                'Hôpital de jour' => ['day', 'Chimiothérapies, transfusions et traitements qui ne nécessitent pas de rester la nuit.', 'العلاج الكيميائي ونقل الدم والعلاجات التي لا تستدعي المبيت.', '420'],
                'Laboratoire d’hématologie' => ['lab', 'Hémogrammes, frottis, myélogrammes et bilans de coagulation.', 'تعداد خلايا الدم واللطاخة وفحص النخاع وتحاليل التخثر.', '430'],
                'Hospitalisation' => ['ward', 'Chambres individuelles pour les patients fragiles, avec protection contre les infections.', 'غرف فردية للمرضى ضعيفي المناعة، مع الوقاية من العدوى.', '440'],
            ],
            'staff' => [
                ['chief', 'Pr', 'Hafida', 'Bendahmane', 'Médical', 'Professeur', 'consultation'],
                ['consultation', 'Dr', 'Toufik', 'Benchaib', 'Médical', 'Maître de conférences A', 'consultation'],
                ['day', 'Dr', 'Lamia', 'Sahraoui', 'Médical', 'Maître assistant', 'day'],
                ['lab', 'Dr', 'Nourredine', 'Bekkouche', 'Médical', 'Maître assistant', 'lab'],
                ['ward', 'Dr', 'Amel', 'Guendouz', 'Médical', 'Praticien spécialiste', 'ward'],
                [null, 'Dr', 'Hichem', 'Benkhelifa', 'Médical', 'Praticien spécialiste', 'day'],
                [null, 'Dr', 'Rym', 'Mahi', 'Médical', 'Résident', 'ward'],
                [null, 'Dr', 'Zakaria', 'Ould Ali', 'Médical', 'Résident', 'lab'],
                [null, null, 'Malika', 'Senouci', 'Paramédical', 'Surveillant médical chef', null],
                [null, null, 'Yasmine', 'Dib', 'Paramédical', 'Infirmier de santé publique', 'day'],
                [null, null, 'Abderrahim', 'Kebir', 'Paramédical', 'Infirmier de santé publique', 'ward'],
                [null, null, 'Siham', 'Louhibi', 'Paramédical', 'Infirmier de santé publique', 'lab'],
                [null, null, 'Fethi', 'Medjahed', 'Paramédical', 'Aide-soignant', 'ward'],
                [null, null, 'Nawel', 'Benosman', 'Autre', 'Secrétaire médicale', 'consultation'],
                [null, null, 'Ghania', 'Rahou', 'Autre', 'Psychologue', 'day'],
            ],
            'acts' => [
                'update' => [
                    'Consultation d’hématologie' => ['Examen, lecture des analyses de sang et proposition d’un bilan ou d’un traitement.', null],
                    'Transfusion sanguine' => ['Apport de globules rouges ou de plaquettes, sous surveillance médicale.', 'Apportez votre carte de groupe sanguin et signalez toute réaction lors d’une transfusion précédente.'],
                    'Séance de chimiothérapie' => ['Administration du traitement prévu par le protocole, en hôpital de jour.', 'Faites la prise de sang demandée avant la séance et venez accompagné si possible.'],
                    'Hémogramme (numération de la formule sanguine)' => ['Comptage des globules rouges, des globules blancs et des plaquettes à partir d’une prise de sang.', 'Le jeûne n’est pas nécessaire.'],
                    'Myélogramme' => ['Prélèvement d’un peu de moelle osseuse, au sternum ou au bassin, sous anesthésie locale.', 'Signalez les traitements qui fluidifient le sang et les allergies aux anesthésiques.'],
                ],
                'create' => [
                    ['Biopsie ostéo-médullaire', 'خزعة نخاع العظم', 'ward', 'Prélèvement d’un petit fragment d’os et de moelle au bassin, sous anesthésie locale.', 'Signalez les traitements qui fluidifient le sang.'],
                    ['Bilan de coagulation', 'تحاليل التخثر', 'lab', 'Analyses sanguines pour rechercher un trouble de la coagulation ou surveiller un traitement.', 'Indiquez vos traitements anticoagulants et l’heure de la dernière prise.'],
                    ['Saignée thérapeutique', 'الفصد العلاجي', 'day', 'Retrait contrôlé d’une quantité de sang, notamment en cas d’excès de fer ou de globules rouges.', 'Buvez de l’eau et prenez un repas léger avant la séance.'],
                    ['Éducation thérapeutique de l’hémophile', 'التثقيف العلاجي لمرضى الناعور', 'consultation', 'Séances pour le patient et sa famille : conduite à tenir en cas de saignement et traitement à domicile.', null],
                ],
            ],
            'works' => [
                ['Registre régional des hémopathies malignes', 'Recherche', 'En cours', 0, 'consultation', 'Recensement des nouveaux cas de leucémies et de lymphomes suivis dans le service.'],
                ['Carnet de suivi du patient sous anticoagulant', 'Projet', 'En cours', 0, 'lab', 'Un carnet simple pour le patient et son médecin traitant.'],
                ['Anémies carentielles chez la femme enceinte', 'Thèse', 'Terminé', 1, 'lab', 'Thèse de doctorat en sciences médicales.'],
                ['Réduction des infections en chambre protégée', 'Projet', 'Terminé', 2, 'ward', 'Nouveau protocole d’hygiène et formation de l’équipe.'],
            ],
            'publications' => [
                ['Les lymphomes de l’adulte : expérience d’un service universitaire', 'H. Bendahmane, T. Benchaib, R. Mahi', 'Revue de démonstration en hématologie', 1],
                ['Prise en charge de l’hémophilie : évolution sur dix ans', 'A. Guendouz, H. Bendahmane', 'Revue de démonstration en hématologie', 1],
                ['Place du myélogramme dans le bilan des cytopénies', 'N. Bekkouche, Z. Ould Ali', 'Cahiers de démonstration médicale', 2],
                ['Tolérance de la chimiothérapie en hôpital de jour', 'L. Sahraoui, H. Benkhelifa, H. Bendahmane', 'Cahiers de démonstration médicale', 3],
            ],
            'banner' => 'images/card-hospitalisation.jpg',
            'gallery' => [
                ['images/card-hospitalisation.jpg', 'Chambre d’hospitalisation', 'غرفة الاستشفاء'],
                ['images/card-service.jpg', 'Couloir du service', 'رواق المصلحة'],
                ['images/card-recrutement.jpg', 'L’équipe soignante au travail', 'الفريق الطبي أثناء العمل'],
            ],
        ];
    }
}
