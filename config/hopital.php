<?php

/*
|--------------------------------------------------------------------------
| Identité de l'établissement
|--------------------------------------------------------------------------
| Modifiez ces valeurs (ou les variables .env correspondantes) pour
| rebaptiser le site. Le logo se trouve dans public/images/logo.svg.
*/

return [
    'name' => env('HOPITAL_NAME', 'Hôpital Horizon'),
    'short_name' => env('HOPITAL_SHORT_NAME', 'HORIZON'),
    'baseline' => env('HOPITAL_BASELINE', 'Centre hospitalier universitaire'),
    'logo' => env('HOPITAL_LOGO', 'images/logo.svg'),

    // Titre de la page d'accueil (2 lignes, la 2e est en couleur secondaire)
    'hero_line_1' => 'Mobilisés chaque jour',
    'hero_line_2' => 'pour votre santé',

    'phone' => '01 23 45 67 89',
    'address' => '1 avenue de l’Exemple, 00000 Ville',
    'email' => 'contact@exemple.fr',

    'social' => [
        'Facebook' => '#',
        'LinkedIn' => '#',
        'Instagram' => '#',
        'YouTube' => '#',
    ],

    // Menu principal (mega-menu). Chaque rubrique contient des colonnes de liens.
    'menu' => [
        'Patients & visiteurs' => [
            'Préparer ma venue' => [
                'Prendre rendez-vous' => '/en-construction',
                'Préparer mon hospitalisation' => '/en-construction',
                'Tarifs et frais de séjour' => '/en-construction',
            ],
            'Pendant mon séjour' => [
                'Droits du patient' => '/en-construction',
                'Visites et horaires' => '/en-construction',
                'Associations de patients' => '/en-construction',
            ],
        ],
        'Offre de soins' => [
            'Trouver' => [
                'Un service médical' => '/services',
                'Un professionnel de santé' => '/professionnels',
                'Un établissement' => '/etablissements',
            ],
            'Urgences' => [
                'Urgences adultes' => '/en-construction',
                'Urgences pédiatriques' => '/en-construction',
            ],
        ],
        'Recherche & innovation' => [
            'Recherche' => [
                'Essais cliniques' => '/en-construction',
                'Équipes de recherche' => '/en-construction',
            ],
            'Innovation' => [
                'Projets innovants' => '/en-construction',
            ],
        ],
        'Formation' => [
            'Se former' => [
                'Écoles et instituts' => '/en-construction',
                'Formation continue' => '/en-construction',
            ],
        ],
        "L'hôpital" => [
            'Découvrir' => [
                'Qui sommes-nous ?' => '/en-construction',
                'Actualités' => '/actualites',
                'Recrutement' => '/en-construction',
            ],
            'Nous soutenir' => [
                'Faire un don' => '/en-construction',
                'Mécénat' => '/en-construction',
            ],
        ],
    ],

    // Liens de la barre supérieure
    'top_links' => [
        'Espace professionnels' => '/en-construction',
        'Recrutement' => '/en-construction',
        'Faire un don' => '/en-construction',
        'Nous contacter' => '/en-construction',
    ],
];
