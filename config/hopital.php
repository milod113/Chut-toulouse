<?php

/*
|--------------------------------------------------------------------------
| Identité de l'établissement
|--------------------------------------------------------------------------
| Valeurs de départ. Elles se modifient dans l'administration (Réglages), qui
| est prioritaire. Le logo livré est public/images/logo-chu.png (version
| recadrée de « public/Logo CHU.jpg »). Le menu se gère dans Menu.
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
        ['value' => '1986', 'label' => 'année de fondation'],
        ['value' => '646', 'label' => 'lits'],
        ['value' => '44', 'label' => 'services et laboratoires'],
        ['value' => '1,5 M', 'label' => 'd’habitants couverts'],
        ['value' => '13 ha', 'label' => 'de superficie'],
    ],

    'social' => [
        'LinkedIn' => 'https://dz.linkedin.com/company/university-hospital-center-tlemcen',
    ],
];
