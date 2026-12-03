<?php

/*
|--------------------------------------------------------------------------
| Identité de l'établissement
|--------------------------------------------------------------------------
| Modifiez ces valeurs (ou les variables .env correspondantes) pour
| rebaptiser le site. Le logo se trouve dans public/images/logo-chu.png
| (version recadrée de « public/Logo CHU.jpg »).
*/

return [
    'name' => env('HOPITAL_NAME', 'CHU Dr Tidjani Damerdji de Tlemcen'),
    'short_name' => env('HOPITAL_SHORT_NAME', 'TLEMCEN'),
    'baseline' => env('HOPITAL_BASELINE', 'Centre hospitalo-universitaire'),
    'logo' => env('HOPITAL_LOGO', 'images/logo-chu.png'),

    // Titre de la page d'accueil (2 lignes, la 2e est en couleur secondaire)
    'hero_line_1' => 'Mobilisés chaque jour',
    'hero_line_2' => 'pour votre santé',

    'name_ar' => 'المركز الاستشفائي الجامعي د. تيجاني دمرجي بتلمسان',

    'phone' => '+213 43 41 72 34',
    'fax' => '+213 43 41 72 14',
    'address' => '05, boulevard Mohammed V, 13000 Tlemcen, Algérie',
    'email' => 'chut@chu-tlemcen.dz',

    // Chiffres clés (source : page LinkedIn de l'établissement)
    'figures' => [
        '1986' => 'année de fondation',
        '646' => 'lits',
        '44' => 'services et laboratoires',
        '1,5 M' => 'd’habitants couverts',
        '13 ha' => 'de superficie',
    ],

    'social' => [
        'LinkedIn' => 'https://dz.linkedin.com/company/university-hospital-center-tlemcen',
    ],

    // Menu principal (mega-menu). Chaque rubrique contient des colonnes de liens.
    'menu' => [
        'Patients & visiteurs' => [
            'Préparer ma venue' => [
                'Prendre rendez-vous' => '/pages/prendre-rendez-vous',
                'Préparer mon hospitalisation' => '/pages/preparer-mon-hospitalisation',
                'Tarifs et frais de séjour' => '/pages/tarifs-et-frais-de-sejour',
            ],
            'Pendant mon séjour' => [
                'Droits du patient' => '/pages/droits-du-patient',
                'Visites et horaires' => '/pages/visites-et-horaires',
                'Associations de patients' => '/pages/associations-de-patients',
            ],
        ],
        'Offre de soins' => [
            'Trouver' => [
                'Un service médical' => '/services',
                'Un professionnel de santé' => '/professionnels',
                'Un établissement' => '/etablissements',
            ],
            'Urgences' => [
                'Que faire en cas d’urgence' => '/pages/urgences',
            ],
        ],
        'Recherche & innovation' => [
            'Recherche' => [
                'Essais cliniques' => '/pages/essais-cliniques',
                'Équipes de recherche' => '/pages/equipes-de-recherche',
            ],
            'Innovation' => [
                'Projets innovants' => '/pages/projets-innovants',
            ],
        ],
        'Formation' => [
            'Se former' => [
                'Écoles et instituts' => '/pages/ecoles-et-instituts',
                'Formation continue' => '/pages/formation-continue',
            ],
        ],
        "L'hôpital" => [
            'Découvrir' => [
                'Qui sommes-nous ?' => '/a-propos',
                'Nos directions' => '/directions',
                'Actualités' => '/actualites',
                'Recrutement' => '/pages/recrutement',
            ],
        ],
    ],

    // Liens de la barre supérieure
    'top_links' => [
        'Espace professionnels' => '/admin',
        'Recrutement' => '/pages/recrutement',
        'Nous contacter' => '/contact',
    ],
];
