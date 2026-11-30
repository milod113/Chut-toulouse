<?php

use App\Models\Article;
use App\Models\Establishment;
use App\Models\HomeCard;
use App\Models\Practitioner;
use App\Models\QuickLink;
use App\Models\Service;

/*
|--------------------------------------------------------------------------
| Espace d'administration
|--------------------------------------------------------------------------
| Chaque entrée de "resources" génère automatiquement la liste, le formulaire
| de création / modification et la suppression dans /admin.
|
| Types de champs : text, textarea, html, url, number, date, checkbox,
|                   select (options => [...] ou relation => Modèle::class), image, icon
| "columns" : champs affichés dans le tableau de la liste.
| "search"  : champs utilisés par la recherche de la liste.
*/

return [
    'resources' => [
        'cartes' => [
            'model' => HomeCard::class,
            'label' => 'Cartes d’accueil',
            'singular' => 'carte',
            'icon' => 'grid',
            'order' => ['sort_order', 'asc'],
            'columns' => ['image', 'title', 'color', 'sort_order', 'is_active'],
            'search' => ['title'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Titre', 'rules' => 'required|max:255'],
                'url' => ['type' => 'text', 'label' => 'Lien (ex : /services)', 'rules' => 'required|max:255'],
                'image' => ['type' => 'image', 'label' => 'Image'],
                'color' => ['type' => 'select', 'label' => 'Couleur', 'options' => ['primary' => 'Bleu pétrole', 'secondary' => 'Sarcelle'], 'rules' => 'required|in:primary,secondary'],
                'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'rules' => 'nullable|integer|min:0'],
                'is_active' => ['type' => 'checkbox', 'label' => 'Affichée sur l’accueil'],
            ],
        ],

        'liens-rapides' => [
            'model' => QuickLink::class,
            'label' => 'En 1 clic',
            'singular' => 'lien',
            'icon' => 'arrow',
            'order' => ['sort_order', 'asc'],
            'columns' => ['icon', 'label', 'url', 'sort_order'],
            'search' => ['label'],
            'fields' => [
                'label' => ['type' => 'text', 'label' => 'Libellé', 'rules' => 'required|max:255'],
                'url' => ['type' => 'text', 'label' => 'Lien', 'rules' => 'required|max:255'],
                'icon' => ['type' => 'icon', 'label' => 'Icône', 'rules' => 'required'],
                'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'rules' => 'nullable|integer|min:0'],
            ],
        ],

        'services' => [
            'model' => Service::class,
            'label' => 'Services médicaux',
            'singular' => 'service',
            'icon' => 'heart',
            'order' => ['name', 'asc'],
            'columns' => ['name', 'category', 'establishment_id', 'phone'],
            'search' => ['name', 'category'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Nom', 'rules' => 'required|max:255'],
                'slug' => ['type' => 'text', 'label' => 'Adresse URL (laisser vide = automatique)', 'rules' => 'nullable|max:255|alpha_dash'],
                'category' => ['type' => 'text', 'label' => 'Pôle / catégorie', 'rules' => 'nullable|max:255'],
                'establishment_id' => ['type' => 'select', 'label' => 'Établissement', 'relation' => Establishment::class, 'relation_label' => 'name', 'rules' => 'nullable|exists:establishments,id'],
                'phone' => ['type' => 'text', 'label' => 'Téléphone', 'rules' => 'nullable|max:50'],
                'description' => ['type' => 'textarea', 'label' => 'Description', 'rules' => 'nullable'],
            ],
        ],

        'etablissements' => [
            'model' => Establishment::class,
            'label' => 'Établissements',
            'singular' => 'établissement',
            'icon' => 'map',
            'order' => ['name', 'asc'],
            'columns' => ['image', 'name', 'address', 'phone'],
            'search' => ['name', 'address'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Nom', 'rules' => 'required|max:255'],
                'slug' => ['type' => 'text', 'label' => 'Adresse URL (laisser vide = automatique)', 'rules' => 'nullable|max:255|alpha_dash'],
                'address' => ['type' => 'text', 'label' => 'Adresse', 'rules' => 'nullable|max:255'],
                'phone' => ['type' => 'text', 'label' => 'Téléphone', 'rules' => 'nullable|max:50'],
                'image' => ['type' => 'image', 'label' => 'Image'],
                'description' => ['type' => 'textarea', 'label' => 'Description', 'rules' => 'nullable'],
            ],
        ],

        'professionnels' => [
            'model' => Practitioner::class,
            'label' => 'Professionnels de santé',
            'singular' => 'professionnel',
            'icon' => 'users',
            'order' => ['last_name', 'asc'],
            'columns' => ['title', 'last_name', 'first_name', 'specialty', 'service_id'],
            'search' => ['last_name', 'first_name', 'specialty'],
            'fields' => [
                'title' => ['type' => 'select', 'label' => 'Titre', 'options' => ['' => '—', 'Pr' => 'Pr', 'Dr' => 'Dr', 'M.' => 'M.', 'Mme' => 'Mme'], 'rules' => 'nullable|max:20'],
                'first_name' => ['type' => 'text', 'label' => 'Prénom', 'rules' => 'required|max:255'],
                'last_name' => ['type' => 'text', 'label' => 'Nom', 'rules' => 'required|max:255'],
                'specialty' => ['type' => 'text', 'label' => 'Spécialité', 'rules' => 'nullable|max:255'],
                'service_id' => ['type' => 'select', 'label' => 'Service', 'relation' => Service::class, 'relation_label' => 'name', 'rules' => 'nullable|exists:services,id'],
            ],
        ],

        'actualites' => [
            'model' => Article::class,
            'label' => 'Actualités',
            'singular' => 'actualité',
            'icon' => 'document',
            'order' => ['published_at', 'desc'],
            'columns' => ['image', 'title', 'category', 'published_at'],
            'search' => ['title', 'category'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Titre', 'rules' => 'required|max:255'],
                'slug' => ['type' => 'text', 'label' => 'Adresse URL (laisser vide = automatique)', 'rules' => 'nullable|max:255|alpha_dash'],
                'category' => ['type' => 'text', 'label' => 'Catégorie', 'rules' => 'nullable|max:255'],
                'published_at' => ['type' => 'date', 'label' => 'Date de publication', 'rules' => 'nullable|date'],
                'image' => ['type' => 'image', 'label' => 'Image'],
                'excerpt' => ['type' => 'textarea', 'label' => 'Chapô (résumé)', 'rules' => 'nullable'],
                'body' => ['type' => 'html', 'label' => 'Contenu (HTML autorisé : <p>, <h2>, <a>, <ul>...)', 'rules' => 'nullable'],
            ],
        ],
    ],

    // Icônes proposées pour les liens "En 1 clic" (voir resources/views/components/icon.blade.php)
    'icons' => ['calendar', 'phone', 'map', 'euro', 'document', 'heart', 'users', 'search', 'mail', 'grid', 'arrow'],
];
