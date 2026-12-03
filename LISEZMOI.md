# Site du CHU de Tlemcen – Laravel

Site vitrine d'hôpital (Laravel 13, Blade, SQLite) inspiré de la mise en page des sites de CHU :
en-tête avec méga-menu, grand titre d'accueil en deux couleurs, cartes « image + tuile colorée »
avec coin arrondi en bas à droite et flèche verte, rubrique « En 1 clic », actualités,
établissements, pied de page, et barre de navigation mobile en bas (Menu / En 1 clic / Recherche).

Le nom, le logo et les coordonnées sont ceux du CHU Dr Tidjani Damerdji de Tlemcen. Les images sont des
illustrations provisoires. La liste des services est partielle, et les professionnels et actualités sont
vides : à compléter et valider auprès de l’établissement avant toute mise en ligne.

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

## Administration

```bash
php artisan migrate
php artisan app:create-admin admin@exemple.dz   # relancer pour réinitialiser le mot de passe
```

Les pages d’information (`/pages/...`) se rédigent dans l’admin. Leur texte de départ vient de
`database/seeders/PageSeeder.php` (`php artisan db:seed --class=PageSeeder`).

Tableau de bord : `/admin` (pages, actualités, services, professionnels, établissements).

## Fiche d’un service

Dans `/admin` → Services → Modifier : présentation, unités, personnel, actes, travaux et publications.
Un membre du personnel n’apparaît sur le site que si « Afficher sur le site public » est coché.
Pour les photos et les PDF, lancez une fois `php artisan storage:link`.

## Comptes des chefs de service

Dans `/admin` → Comptes, un administrateur crée un compte rattaché à un service. Ce compte ne modifie que
la fiche de ce service (pas son nom, son pôle, son établissement ni son chef). Chacun change son mot de passe
dans « Mon mot de passe ». Les comptes administrateurs se créent avec `php artisan app:create-admin`.

## Annonces et validation

- `/admin` → Annonces : bandeau en haut du site, avec période d’affichage (heure d’Algérie).
- Les saisies d’un chef de service attendent dans « À valider » ; rien ne change sur le site avant approbation.
  Exception : décocher « Afficher sur le site public » retire la personne immédiatement.

## Contact et réclamations

Le formulaire `/contact` enregistre les messages, lisibles dans `/admin` → Messages (administrateurs seulement).
Les données sont chiffrées avec `APP_KEY` : **sauvegardez cette clé**, sans elle les messages sont illisibles.
Aucun e-mail n’est envoyé et rien n’est effacé automatiquement.

## Directions

`/directions` sur le site, `/admin` → Directions : présentation, organisation, équipe, actualités, documents et galerie.
Un compte peut être rattaché à une direction ; ses saisies attendent la validation de l’administrateur.
Départ : `php artisan db:seed --class=DirectionSeeder` (trame à valider avec l’organigramme réel).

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
| `/a-propos` | Présentation, chiffres clés et contact |
| `/en-construction` | Page générique pour les liens pas encore créés |

## Personnaliser

| Quoi | Où |
|---|---|
| Couleurs, police, arrondis | `public/css/app.css` (variables en haut du fichier) |
| Nom, titre d'accueil, téléphone, adresse, menus, réseaux sociaux | `config/hopital.php` |
| Logo | `public/images/logo-chu.png` (ou changez `logo` dans `config/hopital.php`) |
| Cartes de l'accueil | `database/seeders/HomeCardSeeder.php` (table `home_cards`) |
| Liens « En 1 clic » | `database/seeders/QuickLinkSeeder.php` (table `quick_links`) |
| Services, établissements, médecins, actualités | `database/seeders/*Seeder.php` |
| Images | `public/images/` (remplacez les SVG par vos photos .jpg et mettez à jour les seeders) |
| Gabarit général | `resources/views/layouts/app.blade.php` |
| En-tête / pied / barre mobile | `resources/views/partials/` |
| Composants (carte, icône, recherche…) | `resources/views/components/` |

Après avoir modifié un seeder : `php artisan migrate:fresh --seed`.

Couleurs de la maquette :

- Bleu `#1D4E7C` (tuiles, titres)
- Vert olive `#56721A` (tuiles alternées, 2e ligne du titre)
- Vert clair `#B7D65C` (flèches, accents)
- Fond blanc, fond teinté `#F1F6FA`
