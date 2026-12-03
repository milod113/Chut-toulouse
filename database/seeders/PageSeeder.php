<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Textes de départ, à valider par l’établissement. Une page existante n’est jamais écrasée.
     */
    public function run(): void
    {
        foreach ($this->pages() as $attributes) {
            $page = Page::firstOrNew(['slug' => $attributes['slug']], $attributes);
            $page->section ??= $attributes['section'];
            $page->forceFill(['is_locked' => true])->save();
        }
    }

    /**
     * @return list<array{slug: string, section: string, title: string, summary: string, phones: string, content: string}>
     */
    private function pages(): array
    {
        return [
            [
                'slug' => Page::VALUES,
                'section' => 'À propos du site',
                'title' => 'Notre vision et nos valeurs',
                'summary' => 'Un hôpital universitaire où chaque patient est accueilli avec respect, soigné avec compétence et informé clairement.',
                'phones' => '',
                'content' => <<<'MARKDOWN'
## Nos engagements envers les patients

- Vous accueillir avec respect et vous orienter.
- Vous expliquer votre état et vos soins avec des mots simples.
- Protéger votre intimité et le secret médical.
- Vous prendre en charge selon la gravité de votre état.
- Écouter vos remarques et vos réclamations, et y répondre.

Un avis sur ces engagements ? [Écrivez-nous](/contact).
MARKDOWN,
            ],
            [
                'slug' => Page::ABOUT,
                'section' => 'À propos du site',
                'title' => 'Qui sommes-nous ?',
                'summary' => 'CHU Dr Tidjani Damerdji de Tlemcen',
                'phones' => '',
                'is_validated' => true,
                'content' => <<<'MARKDOWN'
Fondé en 1986, le Centre hospitalo-universitaire Dr Tidjani Damerdji de Tlemcen est établi sur un site de 13 hectares, dans un quartier résidentiel de la ville.

Il réunit 44 services spécialisés et laboratoires, dispose de 646 lits et couvre une population d’environ 1,5 million d’habitants.
MARKDOWN,
            ],
            [
                'slug' => 'urgences',
                'section' => 'Patients et visiteurs',
                'title' => 'Urgences',
                'summary' => 'En cas de danger vital, appelez les secours sans attendre.',
                'phones' => "Protection civile | 14\nProtection civile, numéro vert | 1021\nPolice | 1548\nGendarmerie nationale | 1055\nStandard du CHU | +213 43 41 72 34",
                'content' => <<<'MARKDOWN'
## Appelez immédiatement si la personne

- ne répond pas ou ne respire pas normalement ;
- ressent une douleur dans la poitrine ou a du mal à respirer ;
- présente soudainement une paralysie, une bouche déviée ou des troubles de la parole ;
- saigne abondamment, a une brûlure étendue ou un traumatisme grave ;
- fait des convulsions ou a avalé un produit toxique.

## Pendant l’appel

1. Indiquez le lieu exact et un point de repère.
2. Décrivez ce qui s’est passé et l’état de la personne.
3. Suivez les consignes et ne raccrochez pas avant qu’on vous le demande.

Ne déplacez pas un blessé, sauf en cas de danger immédiat.

## Se rendre au CHU

05, boulevard Mohammed V, 13000 Tlemcen. Les patients sont pris en charge selon la gravité de leur état, et non selon leur ordre d’arrivée.
MARKDOWN,
            ],
            [
                'slug' => 'visites-et-horaires',
                'section' => 'Patients et visiteurs',
                'title' => 'Visites et horaires',
                'summary' => 'Les règles pour rendre visite à un proche hospitalisé.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Horaires de visite

Les horaires peuvent varier d’un service à l’autre. Renseignez-vous auprès du standard ou du service concerné avant de vous déplacer.

## Pendant la visite

- Venez en petit nombre et parlez à voix basse.
- Lavez-vous les mains en entrant et en sortant de la chambre.
- Reportez votre visite si vous avez de la fièvre, une toux ou une maladie contagieuse.
- Demandez l’avis de l’équipe soignante avant d’apporter de la nourriture.
- Ne fumez pas dans l’établissement.
- Sortez de la chambre pendant les soins si l’équipe vous le demande.

## Accessibilité

L’entrée, le parking et les sanitaires sont accessibles en fauteuil roulant.
MARKDOWN,
            ],
            [
                'slug' => 'preparer-mon-hospitalisation',
                'section' => 'Patients et visiteurs',
                'title' => 'Préparer mon hospitalisation',
                'summary' => 'Les documents et les affaires à réunir avant votre admission.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Documents à apporter

- une pièce d’identité ;
- votre carte Chifa ou une attestation d’assurance sociale, si vous en avez une ;
- la lettre d’orientation de votre médecin ;
- vos ordonnances en cours ;
- vos résultats d’analyses, radiographies et comptes rendus.

## Affaires personnelles

- vêtements de nuit et pantoufles ;
- nécessaire de toilette et serviette ;
- lunettes, appareil auditif ou prothèse dentaire, avec leur étui ;
- chargeur de téléphone.

Évitez d’apporter des bijoux et de grosses sommes d’argent.

## Avant l’admission

Signalez à l’équipe vos allergies, vos traitements et une éventuelle grossesse. Si une intervention est prévue, respectez les consignes de jeûne données par le service.
MARKDOWN,
            ],
            [
                'slug' => 'prendre-rendez-vous',
                'section' => 'Patients et visiteurs',
                'title' => 'Prendre rendez-vous',
                'summary' => 'Les consultations se demandent auprès du CHU. La prise de rendez-vous en ligne n’est pas encore disponible.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Comment faire

1. Munissez-vous de la lettre d’orientation de votre médecin.
2. Appelez le standard ou présentez-vous au service concerné.
3. Notez la date, l’heure et le service qui vous recevra.

## Le jour du rendez-vous

Apportez votre pièce d’identité, votre carte Chifa le cas échéant, vos ordonnances et vos résultats d’examens.

## Empêchement

Prévenez le service dès que possible, pour que le créneau profite à un autre patient.

## En cas d’urgence

N’attendez pas un rendez-vous : consultez la page [Urgences](/pages/urgences).
MARKDOWN,
            ],
            [
                'slug' => 'mentions-legales',
                'section' => 'À propos du site',
                'title' => 'Mentions légales',
                'summary' => 'Qui publie ce site et dans quelles conditions.',
                'phones' => '',
                'content' => <<<'MARKDOWN'
## Éditeur

Centre hospitalo-universitaire Dr Tidjani Damerdji de Tlemcen
05, boulevard Mohammed V, 13000 Tlemcen, Algérie
Téléphone : +213 43 41 72 34
Courriel : chut@chu-tlemcen.dz

## Directeur de la publication

À compléter.

## Hébergeur

À compléter : nom, adresse et téléphone.

## Propriété intellectuelle

Le nom, le logo et les contenus de ce site ne peuvent pas être reproduits sans l’autorisation de l’établissement.

## Informations médicales

Les informations de ce site sont générales. Elles ne remplacent pas une consultation.
MARKDOWN,
            ],
            [
                'slug' => 'donnees-personnelles',
                'section' => 'À propos du site',
                'title' => 'Données personnelles',
                'summary' => 'Ce que ce site enregistre et les droits dont vous disposez.',
                'phones' => '',
                'content' => <<<'MARKDOWN'
## Données traitées par ce site

Le formulaire de contact enregistre votre nom, votre adresse e-mail ou votre numéro de téléphone, l’objet et le texte de votre message. Ces données servent uniquement à traiter votre demande ; elles sont chiffrées dans la base et réservées aux personnes autorisées. Le site utilise aussi des cookies techniques nécessaires à son fonctionnement, et le serveur peut enregistrer l’adresse IP et la page demandée.

La police de caractères est chargée depuis Google Fonts : votre navigateur transmet alors son adresse IP à Google.

L’espace d’administration enregistre le nom, l’adresse e-mail et le mot de passe chiffré des personnes autorisées.

## Cadre légal

Le traitement des données personnelles est régi par la loi n° 18-07 du 10 juin 2018, modifiée et complétée par la loi n° 25-11 du 24 juillet 2025. L’autorité de contrôle est l’Autorité nationale de protection des données à caractère personnel (ANPDP).

## Vos droits

Vous pouvez demander à être informé, à accéder à vos données, à les faire rectifier ou à vous opposer à leur traitement, dans les conditions prévues par la loi.

## Exercer vos droits

Écrivez à chut@chu-tlemcen.dz ou par courrier au 05, boulevard Mohammed V, 13000 Tlemcen.

## Durée de conservation

À compléter.
MARKDOWN,
            ],
            [
                'slug' => 'tarifs-et-frais-de-sejour',
                'section' => 'Patients et visiteurs',
                'title' => 'Tarifs et frais de séjour',
                'summary' => 'Se renseigner sur les frais avant et pendant une hospitalisation.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Avant votre admission

Demandez au bureau des entrées quels frais restent à votre charge. Présentez votre pièce d’identité et votre carte Chifa ou une attestation d’assurance sociale, si vous en avez une.

## Tarifs

À compléter : tarifs en vigueur et modalités de prise en charge.

## Un doute sur un montant

Demandez un justificatif détaillé et adressez-vous au bureau des entrées avant votre sortie.
MARKDOWN,
            ],
            [
                'slug' => 'payer-ma-facture',
                'section' => 'Patients et visiteurs',
                'title' => 'Payer ma facture',
                'summary' => 'Le paiement en ligne n’est pas disponible.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Comment payer

Adressez-vous à l’établissement. Appelez le standard pour connaître le bureau, les horaires et les moyens de paiement acceptés.

## À apporter

- la facture ou l’avis de paiement ;
- votre pièce d’identité ;
- les justificatifs de prise en charge.

Conservez le reçu qui vous est remis.

## Attention aux fraudes

Ce site ne vous demande jamais de numéro de carte ni de paiement.
MARKDOWN,
            ],
            [
                'slug' => 'demander-mon-dossier-medical',
                'section' => 'Patients et visiteurs',
                'title' => 'Demander mon dossier médical',
                'summary' => 'Obtenir des documents sur les soins que vous avez reçus au CHU.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Préparer votre demande

1. Rédigez une demande écrite et signée.
2. Précisez le service, les dates de votre passage et les documents souhaités.
3. Joignez une copie de votre pièce d’identité.
4. Déposez la demande auprès de l’établissement ou envoyez-la par courrier au 05, boulevard Mohammed V, 13000 Tlemcen.

## Pour un proche

Un document prouvant votre droit à faire la demande est nécessaire. Le secret médical s’applique.

## Délais et frais

À compléter.
MARKDOWN,
            ],
            [
                'slug' => 'droits-du-patient',
                'section' => 'Patients et visiteurs',
                'title' => 'Droits du patient',
                'summary' => 'Les principaux droits et devoirs pendant les soins.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Vos droits

- être soigné sans discrimination, dans le respect de votre dignité ;
- recevoir une information claire sur votre état de santé et les soins proposés ;
- donner ou refuser votre consentement, dans les conditions prévues par la loi ;
- bénéficier du secret médical et du respect de votre vie privée.

## Vos devoirs

- respecter le personnel, les autres patients et le règlement intérieur ;
- donner des informations exactes sur votre santé et vos traitements ;
- prendre soin des locaux et du matériel.

## Cadre légal

Ces droits relèvent notamment de la loi n° 18-11 du 2 juillet 2018 relative à la santé.

## Faire une réclamation

Parlez-en d’abord à l’équipe du service, puis adressez un courrier à la direction de l’établissement.
MARKDOWN,
            ],
            [
                'slug' => 'associations-de-patients',
                'section' => 'Patients et visiteurs',
                'title' => 'Associations de patients',
                'summary' => 'Trouver un soutien auprès d’autres patients et de leurs proches.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Associations partenaires

À compléter : nom, domaine et contact de chaque association.

## Vous représentez une association

Pour proposer un partenariat, écrivez à chut@chu-tlemcen.dz.
MARKDOWN,
            ],
            [
                'slug' => 'essais-cliniques',
                'section' => 'Recherche et innovation',
                'title' => 'Essais cliniques',
                'summary' => 'Participer à une recherche est toujours un choix libre.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Avant d’accepter

- l’équipe vous explique le but, le déroulement, les risques et les bénéfices attendus ;
- vous recevez une information écrite et pouvez poser toutes vos questions ;
- rien ne commence sans votre consentement écrit ;
- vous pouvez refuser ou vous retirer à tout moment, sans conséquence sur vos soins.

## Études en cours

À compléter. Parlez-en à votre médecin.
MARKDOWN,
            ],
            [
                'slug' => 'equipes-de-recherche',
                'section' => 'Recherche et innovation',
                'title' => 'Équipes de recherche',
                'summary' => 'La recherche menée au sein du CHU.',
                'phones' => '',
                'content' => <<<'MARKDOWN'
## Nos équipes

À compléter : nom de chaque équipe, thème de recherche, responsable et contact.

## Collaborer avec nous

Écrivez à chut@chu-tlemcen.dz en précisant votre institution et votre projet.
MARKDOWN,
            ],
            [
                'slug' => 'projets-innovants',
                'section' => 'Recherche et innovation',
                'title' => 'Projets innovants',
                'summary' => 'Les projets qui font évoluer les soins et l’organisation de l’hôpital.',
                'phones' => '',
                'content' => <<<'MARKDOWN'
## Projets en cours

À compléter : titre du projet, service porteur, objectif et état d’avancement.

## Proposer une idée

Écrivez à chut@chu-tlemcen.dz.
MARKDOWN,
            ],
            [
                'slug' => 'ecoles-et-instituts',
                'section' => 'Formation et emploi',
                'title' => 'Écoles et instituts',
                'summary' => 'Se former aux métiers de la santé en lien avec le CHU.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Formations accueillies

À compléter : écoles, instituts et filières concernés.

## Stages

La demande de stage passe en général par votre établissement de formation. Joignez le nom de la filière, la période souhaitée et le service demandé.
MARKDOWN,
            ],
            [
                'slug' => 'formation-continue',
                'section' => 'Formation et emploi',
                'title' => 'Formation continue',
                'summary' => 'Actualiser les compétences des professionnels de santé.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Programme

À compléter : intitulés, dates, public concerné et conditions d’inscription.

## Se renseigner

Écrivez à chut@chu-tlemcen.dz en précisant votre fonction et la formation recherchée.
MARKDOWN,
            ],
            [
                'slug' => 'recrutement',
                'section' => 'Formation et emploi',
                'title' => 'Recrutement',
                'summary' => 'Travailler au CHU de Tlemcen.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Offres en cours

Les avis sont publiés sur la page [Concours et recrutement](/concours).

## Comment postuler

Les recrutements d’un établissement public suivent des procédures officielles. Consultez les avis publiés et respectez les délais et la liste des pièces demandées.

## Méfiez-vous

Aucun paiement ne doit vous être demandé pour déposer une candidature.
MARKDOWN,
            ],
            [
                'slug' => 'accessibilite',
                'section' => 'À propos du site',
                'title' => 'Accessibilité',
                'summary' => 'L’accès à l’établissement et à ce site pour toutes et tous.',
                'phones' => 'Standard du CHU | +213 43 41 72 34',
                'content' => <<<'MARKDOWN'
## Dans l’établissement

L’entrée, le parking et les sanitaires sont accessibles en fauteuil roulant.

## Sur ce site

- un lien permet d’aller directement au contenu ;
- les éléments actifs au clavier sont mis en évidence ;
- l’affichage s’adapte aux téléphones.

Aucun audit d’accessibilité n’a encore été réalisé.

## Signaler une difficulté

Écrivez à chut@chu-tlemcen.dz en indiquant la page concernée.
MARKDOWN,
            ],
        ];
    }
}
