# Site hospitalier – Laravel

Site vitrine d'hôpital (Laravel 13, Blade, SQLite) inspiré de la mise en page des sites de CHU :
en-tête avec méga-menu, grand titre d'accueil en deux couleurs, cartes « image + tuile colorée »
avec coin arrondi en bas à droite et flèche verte, rubrique « En 1 clic », actualités,
établissements, pied de page, et barre de navigation mobile en bas (Menu / En 1 clic / Recherche).

Le nom, le logo, les images et les textes sont **fictifs** : remplacez-les par les vôtres.

## Installation

Prérequis : PHP 8.3+, Composer. (Node/npm n'est **pas** nécessaire : le CSS et le JS sont dans `public/`.)

```bash
cd hopital
composer install
cp .env.example .env          # si le fichier .env n'existe pas
php artisan key:generate
touch database/database.sqlite   # Windows : créez un fichier vide database\database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Ouvrez ensuite http://127.0.0.1:8000

Pour utiliser MySQL plutôt que SQLite, modifiez `DB_CONNECTION`, `DB_DATABASE`, etc. dans `.env`
puis relancez `php artisan migrate:fresh --seed`.

## Pages

| URL | Contenu |
|---|---|
| `/` | Accueil : titre, cartes, En 1 clic, actualités, établissements, don |
| `/professionnels` | Recherche d'un personnel de santé |
| `/services` | Recherche d'un service médical (mot-clé + filtres par pôle) |
| `/services/{slug}` | Fiche service |
| `/etablissements` | Liste des établissements (cartes) |
| `/etablissements/{slug}` | Fiche établissement |
| `/actualites` | Actualités |
| `/recherche?q=` | Recherche globale |
| `/en-construction` | Page générique pour les liens pas encore créés |

## Personnaliser

| Quoi | Où |
|---|---|
| Couleurs, police, arrondis | `public/css/app.css` (variables en haut du fichier) |
| Nom, titre d'accueil, téléphone, adresse, menus, réseaux sociaux | `config/hopital.php` |
| Logo | `public/images/logo.svg` (ou changez `logo` dans `config/hopital.php`) |
| Cartes de l'accueil | `database/seeders/HomeCardSeeder.php` (table `home_cards`) |
| Liens « En 1 clic » | `database/seeders/QuickLinkSeeder.php` (table `quick_links`) |
| Services, établissements, médecins, actualités | `database/seeders/*Seeder.php` |
| Images | `public/images/` (remplacez les SVG par vos photos .jpg et mettez à jour les seeders) |
| Gabarit général | `resources/views/layouts/app.blade.php` |
| En-tête / pied / barre mobile | `resources/views/partials/` |
| Composants (carte, icône, recherche…) | `resources/views/components/` |

Après avoir modifié un seeder : `php artisan migrate:fresh --seed`.

Couleurs de la maquette :

- Bleu pétrole `#00506E` (tuiles, titres)
- Sarcelle `#127C86` (tuiles alternées, 2e ligne du titre)
- Vert clair `#9BD14B` (flèches, accents)
- Fond blanc, fond teinté `#EEF6F8`

## Administration

Ouvrez http://127.0.0.1:8000/admin

- Compte par défaut : `admin@exemple.fr` / `password` (créé par `php artisan migrate:fresh --seed`).
  **Changez le mot de passe** dès la première connexion (menu « Mon profil »), ou définissez
  `ADMIN_EMAIL` et `ADMIN_PASSWORD` dans `.env` avant de lancer les seeders.
- Le tableau de bord permet d'ajouter, modifier et supprimer : cartes d'accueil, liens « En 1 clic »,
  services, établissements, professionnels de santé et actualités.
- Les images envoyées sont enregistrées dans `public/uploads/`.
- Pour ajouter un champ ou une nouvelle rubrique à l'admin, modifiez `config/admin.php`
  (les listes et formulaires sont générés automatiquement à partir de ce fichier).
