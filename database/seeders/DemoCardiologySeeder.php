<?php

namespace Database\Seeders;

/**
 * Démonstration du service de cardiologie : données FICTIVES.
 */
class DemoCardiologySeeder extends DemoServiceSeeder
{
    protected function slug(): string
    {
        return 'cardiologie';
    }

    protected function content(): array
    {
        return [
            'presentation' => [
                'phone' => config('hopital.phone').' (poste 200)',
                'email' => 'cardiologie.exemple@example.com',
                'beds' => 42,
                'location' => 'Pavillon B, 2e étage',
                'location_ar' => 'الجناح ب، الطابق الثاني',
                'consultation_hours' => 'Du dimanche au jeudi, de 8 h 30 à 14 h, sur rendez-vous',
                'consultation_hours_ar' => 'من الأحد إلى الخميس، من 8:30 إلى 14:00، بموعد مسبق',
                'description' => 'Le service de cardiologie prend en charge les maladies du cœur et des vaisseaux : insuffisance cardiaque, maladie coronaire, troubles du rythme, hypertension artérielle sévère et valvulopathies. Il accueille les patients en consultation, en hospitalisation et en soins intensifs, et dispose d’un plateau d’explorations non invasives.',
                'description_ar' => 'تتكفل مصلحة أمراض القلب بأمراض القلب والأوعية: القصور القلبي، أمراض الشرايين التاجية، اضطرابات النظم، ارتفاع الضغط الحاد وأمراض الصمامات. وتستقبل المرضى في الفحوصات والاستشفاء والعناية المركزة، وتتوفر على وحدة للاستكشافات غير الجراحية.',
                'missions' => "Diagnostic et traitement des maladies cardiovasculaires.\nPrise en charge des urgences cardiologiques, jour et nuit.\nPrévention et éducation thérapeutique des patients.\nFormation des étudiants en médecine et des résidents.\nRecherche clinique en cardiologie.",
                'missions_ar' => "تشخيص أمراض القلب والأوعية وعلاجها.\nالتكفل بالاستعجالات القلبية ليلاً ونهاراً.\nالوقاية والتثقيف العلاجي للمرضى.\nتكوين طلبة الطب والأطباء المقيمين.\nالبحث السريري في أمراض القلب.",
            ],
            'units' => [
                'Consultation de cardiologie' => ['consultation', 'Consultations programmées, suivi des patients cardiaques et avis pour les autres services.', 'الفحوصات المبرمجة ومتابعة مرضى القلب وتقديم الرأي للمصالح الأخرى.', '210'],
                'Explorations fonctionnelles' => ['explorations', 'Électrocardiogrammes, échographies cardiaques, Holter et épreuves d’effort.', 'تخطيط القلب وتخطيط صدى القلب والهولتر واختبارات الجهد.', '214'],
                'Soins intensifs cardiologiques' => ['intensive', 'Surveillance continue des patients en phase aiguë : infarctus, troubles graves du rythme, insuffisance cardiaque sévère.', 'مراقبة مستمرة للمرضى في المرحلة الحادة: الجلطة، اضطرابات النظم الخطيرة، القصور القلبي الحاد.', '220'],
                'Hospitalisation' => ['ward', 'Prise en charge des patients hospitalisés pour un bilan ou un traitement.', 'التكفل بالمرضى المقيمين من أجل الفحص أو العلاج.', '225'],
            ],
            'staff' => [
                ['chief', 'Pr', 'Karim', 'Bensalem', 'Médical', 'Professeur', 'consultation'],
                ['explorations', 'Pr', 'Nadia', 'Hamidi', 'Médical', 'Maître de conférences A', 'explorations'],
                ['intensive', 'Dr', 'Yacine', 'Mebarki', 'Médical', 'Maître de conférences B', 'intensive'],
                ['ward', 'Dr', 'Samira', 'Belkacem', 'Médical', 'Maître assistant', 'ward'],
                ['consultation', 'Dr', 'Rachid', 'Ouali', 'Médical', 'Maître assistant', 'consultation'],
                [null, 'Dr', 'Leïla', 'Kaddour', 'Médical', 'Praticien spécialiste', 'explorations'],
                [null, 'Dr', 'Sofiane', 'Haddad', 'Médical', 'Praticien spécialiste', 'intensive'],
                [null, 'Dr', 'Imane', 'Zerrouki', 'Médical', 'Résident', 'ward'],
                [null, 'Dr', 'Walid', 'Benamar', 'Médical', 'Résident', 'intensive'],
                [null, 'Dr', 'Asma', 'Boudiaf', 'Médical', 'Résident', 'consultation'],
                [null, null, 'Fatima', 'Rahmani', 'Paramédical', 'Surveillant médical chef', null],
                [null, null, 'Mohamed', 'Saidi', 'Paramédical', 'Infirmier de santé publique', 'intensive'],
                [null, null, 'Amina', 'Cherif', 'Paramédical', 'Infirmier de santé publique', 'ward'],
                [null, null, 'Hakim', 'Bouziane', 'Paramédical', 'Infirmier de santé publique', 'explorations'],
                [null, null, 'Khadidja', 'Mansouri', 'Paramédical', 'Aide-soignant', 'ward'],
                [null, null, 'Souad', 'Tahraoui', 'Autre', 'Secrétaire médicale', 'consultation'],
                [null, null, 'Omar', 'Lakhdari', 'Autre', 'Brancardier', null],
            ],
            'acts' => [
                'update' => [
                    'Consultation de cardiologie' => ['Examen clinique, lecture des examens et adaptation du traitement.', 'Apportez votre lettre d’orientation, vos ordonnances et vos derniers examens.'],
                    'Électrocardiogramme' => ['Enregistrement de l’activité électrique du cœur, en quelques minutes et sans douleur.', null],
                    'Échocardiographie' => ['Échographie du cœur pour étudier les cavités, les valves et la contraction.', null],
                    'Holter rythmique' => ['Enregistrement du rythme cardiaque pendant 24 heures, à domicile.', 'Prévoyez de revenir le lendemain pour retirer l’appareil. Pas de douche pendant l’enregistrement.'],
                ],
                'create' => [
                    ['Épreuve d’effort', 'تخطيط القلب بالجهد', 'explorations', 'Électrocardiogramme enregistré pendant un effort sur vélo, sous surveillance médicale.', 'Venez en tenue de sport et ne prenez pas de repas copieux dans les deux heures qui précèdent.'],
                    ['Holter tensionnel (MAPA)', 'قياس الضغط الشرياني المتنقل', 'explorations', 'Mesure automatique de la tension artérielle pendant 24 heures.', null],
                    ['Cardioversion électrique', 'تقويم نظم القلب الكهربائي', 'intensive', 'Retour à un rythme normal par un choc électrique bref, sous anesthésie courte.', 'Restez à jeun depuis minuit. Une personne doit vous raccompagner.'],
                    ['Éducation thérapeutique', 'التثقيف العلاجي', 'ward', 'Séances pour mieux connaître sa maladie, son traitement et les signes qui doivent alerter.', null],
                ],
            ],
            'works' => [
                ['Registre des syndromes coronariens aigus de la région de Tlemcen', 'Recherche', 'En cours', 0, 'intensive', 'Suivi des patients admis pour un infarctus : délais de prise en charge et évolution à un an.'],
                ['Insuffisance cardiaque : parcours de soins après la sortie', 'Projet', 'En cours', 0, 'ward', 'Consultation infirmière et appel téléphonique à J7 pour réduire les réhospitalisations.'],
                ['Hypertension artérielle du sujet jeune : étude de 200 cas', 'Thèse', 'Terminé', 1, 'consultation', 'Thèse de doctorat en sciences médicales.'],
                ['Mise en place de l’épreuve d’effort', 'Projet', 'Terminé', 2, 'explorations', 'Formation de l’équipe et ouverture de l’activité.'],
            ],
            'publications' => [
                ['Profil des patients hospitalisés pour insuffisance cardiaque : expérience d’un centre universitaire', 'K. Bensalem, S. Belkacem, I. Zerrouki', 'Revue de démonstration en cardiologie', 1],
                ['Délais de prise en charge de l’infarctus du myocarde dans l’ouest algérien', 'Y. Mebarki, S. Haddad, K. Bensalem', 'Revue de démonstration en cardiologie', 1],
                ['Apport du Holter dans l’exploration des palpitations', 'N. Hamidi, L. Kaddour', 'Cahiers de démonstration médicale', 2],
                ['Observance du traitement antihypertenseur : enquête en consultation', 'R. Ouali, A. Boudiaf, K. Bensalem', 'Cahiers de démonstration médicale', 3],
            ],
            'banner' => 'images/card-service.jpg',
            'gallery' => [
                ['images/card-service.jpg', 'Couloir des explorations', 'رواق الاستكشافات'],
                ['images/card-hospitalisation.jpg', 'Chambre d’hospitalisation', 'غرفة الاستشفاء'],
                ['images/card-recrutement.jpg', 'Une intervention au bloc', 'تدخل في قاعة العمليات'],
            ],
        ];
    }
}
