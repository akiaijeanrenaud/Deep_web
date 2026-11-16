<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Activite;
use App\Models\Actualite;
use App\Models\Anneescolaire;
use App\Models\Annexe;
use App\Models\Carrousel;
use App\Models\Caroussel;
use App\Models\Communique;
use App\Models\Concour;
use App\Models\Decision;
use App\Models\Demande;
use App\Models\Diplome;
use App\Models\DirectionsRegionale;
use App\Models\DocAnnexeAutorisation;
use App\Models\DocAnnexeCncsep;
use App\Models\DocCommuniqueAutorisation;
use App\Models\DocCommuniqueCncsep;
use App\Models\Domaine;
use App\Models\Equipe;
use App\Models\Etablissement;
use App\Models\EtablissementAnnee;
use App\Models\EtablissementsFiliere;
use App\Models\Examen;
use App\Models\Faq;
use App\Models\Filiere;
use App\Models\Fonction;
use App\Models\LiensExterne;
use App\Models\Mediatheque;
use App\Models\Message;
use App\Models\MessagesDeroulant;
use App\Models\Mission;
use App\Models\Newsletter;
use App\Models\Organisation;
use App\Models\Orientation;
use App\Models\Parametre;
use App\Models\Partenaire;
use App\Models\Passerelle;
use App\Models\Popup;
use App\Models\Reaffectation;
use App\Models\RendezVous;
use App\Models\ReseauxSociaux;
use App\Models\Resultat;
use App\Models\ResultatExaman;
use App\Models\Souscripteur;
use App\Models\Statistique;
use App\Models\Texte;
use App\Models\Transfert;
use App\Models\TypeDemande;
use App\Models\TypeRapport;
use App\Models\TypeTexte;
use App\Models\Utilisateur;
use App\Models\ValeurEngagement;

class DemoDataSeeder extends Seeder
{
    /**
     * Images already présentes dans public/uploads/images
     */
    private array $images = [
        'images/05f5aa163556cb01542e5e6445f31b66.png',
        'images/0d512b017a11f5d2a0b4e953273beba1.jpg',
        'images/2aaac967b80c0331f1ada996559cb041.jpg',
        'images/45f0817d71a5236b621234dfae10d10a.jpg',
        'images/53f7c5e15da84356c6590b51c0715621.jpeg',
        'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg',
        'images/81232e3c9705f616f9cee2d39ddb7c7c.png',
        'images/891467de6364fae1dd737a0211ac4e4a.png',
        'images/ae5b8ff082acc6a46ce9d685e15423fe.jpg',
        'images/bcd60713aefabaa4a2fdecc75a12edd6.jpg',
        'images/c0f968bafeb9563169e03f6a74441179.jpg',
        'images/cdd16c02f26dbe2fe1d8a5ccac13c0df.jpg',
        'images/dffd10ffe6cf0353e08486beacffc588.jpeg',
        'images/f7f479e55dd40791d747c877f84713ca.jpg',
        'images/fb31e20e96a4a2459c09f1ff423577c1.jpg',
        'images/fb4e555164c6f82e59e18d8585653e8a.png',
        'images/hand-signing-document-with-pen.jpg',
    ];

    /**
     * PDF déjà présents dans public/uploads/files
     */
    private array $pdfs = [
        'files/1c8f3494c45f423d216a8ee190fcf3f2.pdf',
        'files/2416a7a9c746e9e86293edc6557e1a51.pdf',
        'files/2602d75dcbd607722ae1e37f7f42d160.pdf',
        'files/5e4263f4b7193ab3b6511a0b6b058ff1.pdf',
        'files/8460d7026f8c61e03086fa5a8a162c83.pdf',
    ];

    public function run(): void
    {
        $now = Carbon::now();

        // ====================================================
        // 1. TABLES DE RÉFÉRENCE (sans dépendances)
        // ====================================================

        $anneeIds = [];
        foreach (['2023-2024', '2024-2025', '2025-2026'] as $i => $libelle) {
            $a = Anneescolaire::create([
                'libelle' => $libelle,
                'abreviation' => str_replace('-', '/', substr($libelle, 2)),
            ]);
            $anneeIds[] = $a->id;
        }

        $diplomeIds = [];
        foreach ([
            ['libelle' => 'CAP - Certificat d\'Aptitude Professionnelle', 'nombre_annee' => '2'],
            ['libelle' => 'BT - Brevet de Technicien', 'nombre_annee' => '3'],
            ['libelle' => 'BTS - Brevet de Technicien Supérieur', 'nombre_annee' => '2'],
            ['libelle' => 'Licence Professionnelle', 'nombre_annee' => '3'],
        ] as $d) {
            $diplomeIds[] = Diplome::create($d)->id;
        }

        $fonctionIds = [];
        foreach ([
            ['titre' => 'Directeur Exécutif', 'description' => 'Direction générale de la DEEP'],
            ['titre' => 'Directeur Adjoint', 'description' => 'Adjoint à la direction générale'],
            ['titre' => 'Chef de Service Pédagogique', 'description' => 'Suivi pédagogique des établissements'],
            ['titre' => 'Chef de Service Administratif', 'description' => 'Gestion administrative et financière'],
            ['titre' => 'Chargé d\'Études', 'description' => 'Études et statistiques'],
        ] as $f) {
            $fonctionIds[] = Fonction::create($f)->id;
        }

        $concourIds = [];
        foreach ([
            ['titre' => 'Concours d\'entrée en BTS', 'description' => 'Concours national d\'accès aux filières BTS', 'image' => $this->images[0], 'lien' => '#'],
            ['titre' => 'Concours CAP', 'description' => 'Concours d\'accès aux centres de formation CAP', 'image' => $this->images[1], 'lien' => '#'],
        ] as $c) {
            $concourIds[] = Concour::create($c)->id;
        }

        $orientationIds = [];
        foreach ([
            ['titre' => 'Orientation post-BEPC', 'description' => 'Orientation des élèves vers les filières techniques après le BEPC', 'lien' => '#'],
            ['titre' => 'Orientation post-BAC', 'description' => 'Orientation vers l\'enseignement supérieur technique', 'lien' => '#'],
        ] as $o) {
            $orientationIds[] = Orientation::create($o)->id;
        }

        $passerelleIds = [];
        foreach ([
            ['titre' => 'Passerelle CAP vers BT', 'description' => 'Conditions de passage du CAP vers le BT'],
            ['titre' => 'Passerelle BT vers BTS', 'description' => 'Conditions de passage du BT vers le BTS'],
        ] as $p) {
            $passerelleIds[] = Passerelle::create($p)->id;
        }

        $transfertIds = [];
        foreach ([
            ['titre' => 'Transfert inter-établissements', 'description' => 'Procédure de transfert d\'un établissement à un autre'],
            ['titre' => 'Transfert inter-filières', 'description' => 'Procédure de transfert d\'une filière à une autre'],
        ] as $t) {
            $transfertIds[] = Transfert::create($t)->id;
        }

        foreach ([
            ['libelle' => 'Demande d\'autorisation d\'ouverture', 'description' => 'Ouverture d\'un nouvel établissement privé'],
            ['libelle' => 'Demande d\'autorisation d\'exercer', 'description' => 'Autorisation d\'exercer pour le personnel enseignant'],
            ['libelle' => 'Demande de transfert/réaffectation', 'description' => 'Transfert ou réaffectation d\'un établissement'],
        ] as $td) {
            TypeDemande::create($td);
        }

        $typeRapportIds = [];
        foreach ([
            ['nom' => 'Rapport d\'activité annuel', 'description' => 'Bilan annuel des activités de l\'établissement'],
            ['nom' => 'Rapport pédagogique', 'description' => 'Suivi pédagogique semestriel'],
            ['nom' => 'Rapport financier', 'description' => 'Bilan financier annuel'],
        ] as $tr) {
            $typeRapportIds[] = TypeRapport::create($tr)->id;
        }

        $typeTexteIds = [];
        foreach ([
            ['libelle' => 'Loi'],
            ['libelle' => 'Décret'],
            ['libelle' => 'Arrêté'],
            ['libelle' => 'Circulaire'],
        ] as $tt) {
            $typeTexteIds[] = TypeTexte::create($tt)->id;
        }

        $directionIds = [];
        foreach ([
            ['chef_lieu' => 'Abidjan', 'libelle' => 'Direction Régionale d\'Abidjan', 'ressort_territorial' => 'Abidjan et environs', 'nom_et_prenom' => 'Konan Yao', 'contact' => '+225 01 02 03 04 05', 'email' => 'dr.abidjan@deep.gouv.ci'],
            ['chef_lieu' => 'Yamoussoukro', 'libelle' => 'Direction Régionale de Yamoussoukro', 'ressort_territorial' => 'District de Yamoussoukro', 'nom_et_prenom' => 'Aka Affoue', 'contact' => '+225 01 02 03 04 06', 'email' => 'dr.yamoussoukro@deep.gouv.ci'],
            ['chef_lieu' => 'Bouaké', 'libelle' => 'Direction Régionale de Bouaké', 'ressort_territorial' => 'Région du Gbêkê', 'nom_et_prenom' => 'Coulibaly Ibrahim', 'contact' => '+225 01 02 03 04 07', 'email' => 'dr.bouake@deep.gouv.ci'],
            ['chef_lieu' => 'San Pedro', 'libelle' => 'Direction Régionale de San Pedro', 'ressort_territorial' => 'Région de San Pedro', 'nom_et_prenom' => 'Tape Marie', 'contact' => '+225 01 02 03 04 08', 'email' => 'dr.sanpedro@deep.gouv.ci'],
        ] as $dr) {
            $directionIds[] = DirectionsRegionale::create($dr)->id;
        }

        Domaine::create([
            'titre_demande_agrement' => 'Demande d\'agrément',
            'sous_titre_demande_agrement' => 'Obtenir l\'agrément pour ouvrir un établissement privé',
            'contenu_demande_agrement' => 'La demande d\'agrément doit être déposée auprès de la DEEP avec le dossier complet.',
            'icon_demande_agrement' => 'fa fa-file-alt',
            'icon_maj_contact_etab' => 'fa fa-address-book',
            'titre_maj_contact_etab' => 'Mise à jour des contacts',
            'sous_titre_maj_contact_etab' => 'Actualiser les informations de contact de l\'établissement',
            'contenu_maj_contact_etab' => 'Toute mise à jour des coordonnées doit être signalée à la direction régionale.',
            'icon_autorisation_exercer' => 'fa fa-id-card',
            'titre_autorisation_exercer' => 'Autorisation d\'exercer',
            'sous_titre_autorisation_exercer' => 'Demande d\'autorisation pour le personnel enseignant',
            'contenu_autorisation_exercer' => 'Tout enseignant du privé doit disposer d\'une autorisation d\'exercer délivrée par la DEEP.',
            'icon_transfert_report' => 'fa fa-exchange-alt',
            'titre_transfert_report' => 'Transfert / Report',
            'sous_titre_transfert_report' => 'Demande de transfert ou de report d\'activité',
            'contenu_transfert_report' => 'Les établissements peuvent solliciter un transfert de site ou un report d\'ouverture.',
            'icon_recueil_capacite' => 'fa fa-clipboard-list',
            'titre_recueil_capacite' => 'Recueil des capacités',
            'sous_titre_recueil_capacite' => 'Déclaration annuelle des capacités d\'accueil',
            'contenu_recueil_capacite' => 'Chaque établissement doit déclarer ses capacités d\'accueil avant la rentrée.',
            'icon_edition_decision' => 'fa fa-gavel',
            'titre_edition_decision' => 'Édition de décision',
            'sous_titre_edition_decision' => 'Édition des décisions administratives',
            'contenu_edition_decision' => 'Les décisions administratives sont éditées et notifiées aux établissements concernés.',
        ]);

        Organisation::create([
            'titre' => 'Organisation de la DEEP',
            'sous_titre' => 'Une structure au service de l\'enseignement privé',
            'text_instit' => 'La Direction de l\'Enseignement et de l\'Évaluation Pédagogique (DEEP) organise et supervise les établissements d\'enseignement technique et professionnel privés.',
            'image' => 'images/organisation deep.jpg',
        ]);

        Parametre::create([
            'mot_du_directeur' => 'Bienvenue sur la plateforme officielle de la DEEP. Notre engagement est de garantir un enseignement technique et professionnel de qualité.',
            'image_directeur' => 'images/directrice.jpg',
            'qui_somme_nous' => 'La DEEP est la structure en charge du suivi et du contrôle des établissements d\'enseignement technique et professionnel privés.',
            'histoires' => 'Créée pour accompagner le développement de l\'enseignement technique privé, la DEEP œuvre depuis plusieurs années à la professionnalisation du secteur.',
            'a_propos' => 'La DEEP veille au respect des normes pédagogiques et administratives par les établissements privés sous sa tutelle.',
            'contacts' => 'Abidjan, Plateau - Tour Administrative',
            'image_video' => 'images/0d512b017a11f5d2a0b4e953273beba1.jpg',
            'lien_video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'localisation' => 'Abidjan, Côte d\'Ivoire',
            'email' => 'contact@deep.gouv.ci',
            'telephone' => '+225 27 20 21 22 23',
        ]);

        // ====================================================
        // 2. TABLES DÉPENDANTES DE NIVEAU 1
        // ====================================================

        $filiereIds = [];
        foreach ([
            ['code' => 'INFO', 'libelle' => 'Informatique de Gestion', 'description' => 'Filière informatique de gestion', 'icone_url' => 'fa fa-laptop-code', 'video_url' => null, 'diplomes_id' => $diplomeIds[2]],
            ['code' => 'COMPTA', 'libelle' => 'Comptabilité et Gestion', 'description' => 'Filière comptabilité et gestion des entreprises', 'icone_url' => 'fa fa-calculator', 'video_url' => null, 'diplomes_id' => $diplomeIds[2]],
            ['code' => 'ELEC', 'libelle' => 'Électrotechnique', 'description' => 'Filière électrotechnique', 'icone_url' => 'fa fa-bolt', 'video_url' => null, 'diplomes_id' => $diplomeIds[1]],
            ['code' => 'COUTURE', 'libelle' => 'Coupe-Couture', 'description' => 'Filière coupe et couture', 'icone_url' => 'fa fa-cut', 'video_url' => null, 'diplomes_id' => $diplomeIds[0]],
            ['code' => 'HOTEL', 'libelle' => 'Hôtellerie et Tourisme', 'description' => 'Filière hôtellerie, restauration et tourisme', 'icone_url' => 'fa fa-utensils', 'video_url' => null, 'diplomes_id' => $diplomeIds[3]],
        ] as $f) {
            $filiereIds[] = Filiere::create($f)->id;
        }

        $teamPhotos = ['images/directrice.jpg', 'images/ministre.jpg', 'images/0d512b017a11f5d2a0b4e953273beba1.jpg', 'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg', 'images/cdd16c02f26dbe2fe1d8a5ccac13c0df.jpg'];
        foreach ([
            ['nom' => 'Mme KOUASSI Adjoua', 'fonctions_id' => $fonctionIds[0]],
            ['nom' => 'M. TRAORE Lassina', 'fonctions_id' => $fonctionIds[1]],
            ['nom' => 'Mme BAMBA Fatou', 'fonctions_id' => $fonctionIds[2]],
            ['nom' => 'M. KONE Yacouba', 'fonctions_id' => $fonctionIds[3]],
            ['nom' => 'Mme N\'GUESSAN Akissi', 'fonctions_id' => $fonctionIds[4]],
        ] as $i => $e) {
            Equipe::create($e + ['image_url' => $teamPhotos[$i]]);
        }

        $etablissementIds = [];
        foreach ([
            ['code' => 'ETB-001', 'nom' => 'Institut Privé Technique d\'Abidjan', 'contact' => '+225 27 20 30 40 50', 'directions_regionales_id' => $directionIds[0]],
            ['code' => 'ETB-002', 'nom' => 'Centre de Formation Professionnelle de Yamoussoukro', 'contact' => '+225 27 30 40 50 60', 'directions_regionales_id' => $directionIds[1]],
            ['code' => 'ETB-003', 'nom' => 'Lycée Technique Privé de Bouaké', 'contact' => '+225 27 31 41 51 61', 'directions_regionales_id' => $directionIds[2]],
            ['code' => 'ETB-004', 'nom' => 'École Privée des Métiers de San Pedro', 'contact' => '+225 27 32 42 52 62', 'directions_regionales_id' => $directionIds[3]],
        ] as $e) {
            $etablissementIds[] = Etablissement::create($e)->id;
        }

        foreach ([
            ['titre' => 'Réussite au BTS Comptabilité', 'description' => '78%', 'concours_id' => $concourIds[0], 'orientations_id' => $orientationIds[0], 'transferts_id' => $transfertIds[0], 'passerelles_id' => $passerelleIds[0]],
            ['titre' => 'Réussite au CAP Électrotechnique', 'description' => '82%', 'concours_id' => $concourIds[1], 'orientations_id' => $orientationIds[1], 'transferts_id' => $transfertIds[1], 'passerelles_id' => $passerelleIds[1]],
            ['titre' => 'Insertion professionnelle des diplômés', 'description' => '65%', 'concours_id' => $concourIds[0], 'orientations_id' => $orientationIds[0], 'transferts_id' => $transfertIds[0], 'passerelles_id' => $passerelleIds[1]],
        ] as $r) {
            Resultat::create($r);
        }

        foreach ([
            ['libelle' => 'Loi n°2023-001 sur l\'enseignement technique privé', 'texte' => 'Texte de loi régissant l\'organisation de l\'enseignement technique et professionnel privé.', 'type_textes_id' => $typeTexteIds[0]],
            ['libelle' => 'Décret n°2023-045 portant organisation de la DEEP', 'texte' => 'Décret fixant les attributions, l\'organisation et le fonctionnement de la DEEP.', 'type_textes_id' => $typeTexteIds[1]],
            ['libelle' => 'Arrêté n°2024-012 fixant les conditions d\'agrément', 'texte' => 'Arrêté précisant les conditions et la procédure d\'agrément des établissements privés.', 'type_textes_id' => $typeTexteIds[2]],
            ['libelle' => 'Circulaire n°2025-003 relative à la rentrée scolaire', 'texte' => 'Circulaire précisant les modalités de la rentrée scolaire pour les établissements privés.', 'type_textes_id' => $typeTexteIds[3]],
        ] as $t) {
            Texte::create($t);
        }

        foreach ([
            ['id' => 1, 'taux' => '78%', 'anneescolaires_id' => $anneeIds[0], 'diplome' => 'BTS'],
            ['id' => 2, 'taux' => '82%', 'anneescolaires_id' => $anneeIds[1], 'diplome' => 'CAP'],
            ['id' => 3, 'taux' => '75%', 'anneescolaires_id' => $anneeIds[2], 'diplome' => 'BT'],
        ] as $re) {
            $id = $re['id'];
            unset($re['id']);
            $m = new ResultatExaman($re);
            $m->id = $id;
            $m->save();
        }

        foreach ([
            ['etablissements_id' => $etablissementIds[0], 'filieres_id' => $filiereIds[0]],
            ['etablissements_id' => $etablissementIds[0], 'filieres_id' => $filiereIds[1]],
            ['etablissements_id' => $etablissementIds[1], 'filieres_id' => $filiereIds[2]],
            ['etablissements_id' => $etablissementIds[2], 'filieres_id' => $filiereIds[3]],
            ['etablissements_id' => $etablissementIds[3], 'filieres_id' => $filiereIds[4]],
        ] as $ef) {
            EtablissementsFiliere::create($ef);
        }

        foreach ([
            ['etablissement_id' => $etablissementIds[0], 'anneescolaire_id' => $anneeIds[2], 'type_rapport_id' => $typeRapportIds[0], 'rapport' => 'files/rapport-activite-etb001.pdf'],
            ['etablissement_id' => $etablissementIds[1], 'anneescolaire_id' => $anneeIds[2], 'type_rapport_id' => $typeRapportIds[1], 'rapport' => 'files/rapport-pedagogique-etb002.pdf'],
            ['etablissement_id' => $etablissementIds[2], 'anneescolaire_id' => $anneeIds[2], 'type_rapport_id' => $typeRapportIds[2], 'rapport' => 'files/rapport-financier-etb003.pdf'],
        ] as $ea) {
            EtablissementAnnee::create($ea);
        }

        // ====================================================
        // 3. CONTENUS AFFICHÉS SUR LA PAGE D'ACCUEIL
        // ====================================================

        // --- Carrousel Hero (corrige les images manquantes) ---
        $existingCarrousels = Carrousel::orderBy('id')->get();
        $carrouselImages = [$this->images[1], $this->images[5], $this->images[11]];
        foreach ($existingCarrousels as $i => $c) {
            $c->image_url = $carrouselImages[$i] ?? $this->images[0];
            $c->active = true;
            $c->save();
        }
        if ($existingCarrousels->isEmpty()) {
            foreach ([
                ['titre' => 'Bienvenue sur la plateforme DEEP', 'description' => 'Direction de l\'Enseignement et de l\'Évaluation Pédagogique', 'image_url' => $this->images[1]],
                ['titre' => 'CNCSEP - Excellence Éducative', 'description' => 'Comité National de Contrôle des Établissements Privés', 'image_url' => $this->images[5]],
                ['titre' => 'Documents Administratifs', 'description' => 'Toutes vos démarches en ligne', 'image_url' => $this->images[11]],
            ] as $c) {
                Carrousel::create($c + ['active' => true]);
            }
        }

        // --- Caroussels (table admin "caroussels") ---
        foreach ([
            ['titre' => 'Excellence dans l\'enseignement technique', 'description' => 'La DEEP au service des établissements privés', 'image_url' => $this->images[2], 'lien_action' => '#', 'active' => 1, 'ordre' => '1'],
            ['titre' => 'Procédures dématérialisées', 'description' => 'Effectuez vos demandes en ligne', 'image_url' => $this->images[3], 'lien_action' => '#', 'active' => 1, 'ordre' => '2'],
            ['titre' => 'Accompagnement des établissements', 'description' => 'Un suivi personnalisé pour chaque établissement', 'image_url' => $this->images[4], 'lien_action' => '#', 'active' => 1, 'ordre' => '3'],
        ] as $c) {
            Caroussel::create($c);
        }

        // --- Communiqués (dont flash info) ---
        $communiques = [
            ['id' => 1, 'titre' => 'Ouverture des inscriptions pour l\'année scolaire 2026-2027', 'fichier' => $this->pdfs[0], 'categorie' => 'Communiqué', 'date_publication' => $now->copy()->subDays(1), 'flash_info' => 1],
            ['id' => 2, 'titre' => 'Suspension temporaire des dépôts de dossiers le 15 juin', 'fichier' => null, 'categorie' => 'Information', 'date_publication' => $now->copy()->subHours(5), 'flash_info' => 1],
            ['id' => 3, 'titre' => 'Réunion des directeurs d\'établissements privés', 'fichier' => $this->pdfs[1], 'categorie' => 'Communiqué', 'date_publication' => $now->copy()->subDays(2), 'flash_info' => 1],
            ['id' => 4, 'titre' => 'Calendrier des examens 2025-2026', 'fichier' => $this->pdfs[2], 'categorie' => 'Examens', 'date_publication' => $now->copy()->subDays(10), 'flash_info' => 0],
            ['id' => 5, 'titre' => 'Note de service relative aux rapports d\'activités', 'fichier' => $this->pdfs[3], 'categorie' => 'Note de service', 'date_publication' => $now->copy()->subDays(20), 'flash_info' => 0],
        ];
        foreach ($communiques as $c) {
            $id = $c['id'];
            unset($c['id']);
            $m = new Communique($c);
            $m->id = $id;
            $m->save();
        }

        // --- Activités ---
        foreach ([
            ['titre' => 'Journée portes ouvertes 2026', 'description' => 'Présentation des filières aux futurs apprenants', 'image_url' => $this->images[6], 'date_activite' => $now->copy()->addDays(15), 'galerie' => $this->images[6]],
            ['titre' => 'Séminaire de formation des directeurs', 'description' => 'Renforcement des capacités managériales des directeurs d\'établissements', 'image_url' => $this->images[7], 'date_activite' => $now->copy()->subDays(7), 'galerie' => $this->images[7]],
            ['titre' => 'Visite de contrôle des établissements', 'description' => 'Campagne de contrôle des normes pédagogiques', 'image_url' => $this->images[8], 'date_activite' => $now->copy()->subDays(30), 'galerie' => $this->images[8]],
        ] as $a) {
            Activite::create($a);
        }

        // --- Actualités ---
        foreach ([
            ['titre' => 'La DEEP lance sa nouvelle plateforme en ligne', 'description' => 'Une plateforme moderne pour faciliter les démarches administratives.', 'contenu' => 'La Direction de l\'Enseignement et de l\'Évaluation Pédagogique met à disposition une nouvelle plateforme en ligne permettant aux établissements de soumettre leurs demandes.', 'galerie' => $this->images[1], 'image_url' => $this->images[1], 'date_publication' => $now->copy()->subDays(1)],
            ['titre' => 'Bilan de l\'année scolaire 2024-2025', 'description' => 'Un taux de réussite en hausse pour les établissements privés.', 'contenu' => 'Le bilan de l\'année scolaire 2024-2025 fait état d\'une progression significative des taux de réussite aux examens.', 'galerie' => $this->images[5], 'image_url' => $this->images[5], 'date_publication' => $now->copy()->subDays(5)],
            ['titre' => 'Nouvelles filières agréées pour la rentrée', 'description' => 'Plusieurs nouvelles filières techniques ont été agréées.', 'contenu' => 'La DEEP a procédé à l\'agrément de nouvelles filières techniques répondant aux besoins du marché de l\'emploi.', 'galerie' => $this->images[9], 'image_url' => $this->images[9], 'date_publication' => $now->copy()->subDays(12)],
            ['titre' => 'Atelier de sensibilisation sur la dématérialisation', 'description' => 'Les établissements formés aux nouvelles procédures en ligne.', 'contenu' => 'Un atelier de sensibilisation a été organisé pour accompagner les établissements dans l\'utilisation des nouveaux services en ligne.', 'galerie' => $this->images[10], 'image_url' => $this->images[10], 'date_publication' => $now->copy()->subDays(20)],
        ] as $a) {
            Actualite::create($a);
        }

        // --- Partenaires ---
        foreach ([
            ['logo' => 'images/CPNTIC.jpeg', 'nom' => 'CPNTIC', 'titre' => 'Cellule de Promotion des NTIC'],
            ['logo' => 'images/DEXC.png', 'nom' => 'DEXC', 'titre' => 'Direction des Examens et Concours'],
            ['logo' => 'images/DOBM.png', 'nom' => 'DOBM', 'titre' => 'Direction de l\'Orientation et des Bourses'],
            ['logo' => 'images/IPNETP.jpg', 'nom' => 'IPNETP', 'titre' => 'Institut Pédagogique National de l\'Enseignement Technique et Professionnel'],
            ['logo' => 'images/logo.png', 'nom' => 'METFPA', 'titre' => 'Ministère de l\'Enseignement Technique, de la Formation Professionnelle et de l\'Apprentissage'],
        ] as $p) {
            Partenaire::create($p);
        }

        // ====================================================
        // 4. AUTRES CONTENUS / FORMULAIRES / DIVERS
        // ====================================================

        foreach ([
            ['titre' => 'Décision portant agrément de l\'Institut Privé Technique d\'Abidjan', 'description' => 'Agrément délivré pour la filière Informatique de Gestion.', 'document_url' => $this->pdfs[0], 'date_decision' => $now->copy()->subDays(60)],
            ['titre' => 'Décision de réaffectation - ETB-002', 'description' => 'Réaffectation administrative de l\'établissement.', 'document_url' => $this->pdfs[1], 'date_decision' => $now->copy()->subDays(45)],
            ['titre' => 'Décision portant autorisation d\'exercer', 'description' => 'Autorisation accordée à 12 enseignants du privé.', 'document_url' => $this->pdfs[2], 'date_decision' => $now->copy()->subDays(15)],
        ] as $d) {
            Decision::create($d);
        }

        foreach ([
            ['titre' => 'Demande d\'autorisation d\'ouverture', 'description' => 'Formulaire de demande d\'ouverture d\'un établissement privé.'],
            ['titre' => 'Demande d\'autorisation d\'exercer', 'description' => 'Formulaire de demande d\'autorisation d\'exercer pour enseignants.'],
            ['titre' => 'Demande de transfert', 'description' => 'Formulaire de demande de transfert d\'établissement.'],
        ] as $d) {
            Demande::create($d);
        }

        foreach ([
            ['titre' => 'Examen du BTS session 2026', 'description' => 'Informations relatives à l\'examen du BTS.', 'image' => $this->images[12], 'lien' => $this->pdfs[2]],
            ['titre' => 'Examen du CAP session 2026', 'description' => 'Informations relatives à l\'examen du CAP.', 'image' => $this->images[13], 'lien' => $this->pdfs[3]],
            ['titre' => 'Examen du BT session 2026', 'description' => 'Informations relatives à l\'examen du BT.', 'image' => $this->images[14], 'lien' => $this->pdfs[4]],
        ] as $e) {
            Examen::create($e);
        }

        foreach ([
            ['question' => 'Comment obtenir l\'agrément pour ouvrir un établissement privé ?', 'reponse' => 'Vous devez soumettre une demande d\'agrément accompagnée du dossier complet via la plateforme en ligne ou auprès de la direction régionale.', 'ordre' => '1'],
            ['question' => 'Quels sont les délais de traitement des demandes ?', 'reponse' => 'Le délai moyen de traitement est de 30 jours ouvrés à compter du dépôt du dossier complet.', 'ordre' => '2'],
            ['question' => 'Comment obtenir une autorisation d\'exercer ?', 'reponse' => 'L\'enseignant doit fournir ses diplômes, son casier judiciaire et un certificat médical via le formulaire dédié.', 'ordre' => '3'],
            ['question' => 'Où consulter les résultats des examens ?', 'reponse' => 'Les résultats sont publiés sur la rubrique "Résultats" de la plateforme dès leur disponibilité.', 'ordre' => '4'],
            ['question' => 'Comment signaler un changement de coordonnées ?', 'reponse' => 'Utilisez le formulaire de mise à jour des contacts disponible dans l\'espace établissement.', 'ordre' => '5'],
        ] as $f) {
            Faq::create($f);
        }

        foreach ([
            ['libelle' => 'METFPA', 'url' => 'https://www.metfpa.gouv.ci'],
            ['libelle' => 'IPNETP', 'url' => 'https://www.ipnetp.education.gouv.ci'],
            ['libelle' => 'Service Public CI', 'url' => 'https://www.servicepublic.gouv.ci'],
        ] as $l) {
            LiensExterne::create($l);
        }

        foreach ([
            ['titre' => 'Cérémonie de remise de diplômes 2025', 'categorie' => 'photo', 'media_url' => $this->images[6]],
            ['titre' => 'Reportage - Visite ministérielle', 'categorie' => 'video', 'media_url' => 'files/49f0ec592ae922022c2e77d8bc89c6d4.mp4'],
            ['titre' => 'Galerie - Journées portes ouvertes', 'categorie' => 'photo', 'media_url' => $this->images[9]],
            ['titre' => 'Présentation institutionnelle de la DEEP', 'categorie' => 'video', 'media_url' => 'files/554e194039c1d0004571a71fac4f92eb.mp4'],
        ] as $m) {
            Mediatheque::create($m);
        }

        foreach ([
            ['nom_expediteur' => 'Yao Kouadio', 'email_expediteur' => 'yao.kouadio@example.com', 'sujet' => 'Question sur la procédure d\'agrément', 'contenu' => 'Bonjour, je souhaiterais connaître les pièces nécessaires pour une demande d\'agrément.', 'lu' => '0'],
            ['nom_expediteur' => 'Aminata Diallo', 'email_expediteur' => 'aminata.diallo@example.com', 'sujet' => 'Suivi de dossier de transfert', 'contenu' => 'Bonjour, où en est le traitement de mon dossier de transfert déposé le mois dernier ?', 'lu' => '1'],
            ['nom_expediteur' => 'Jean Brou', 'email_expediteur' => 'jean.brou@example.com', 'sujet' => 'Problème de connexion à la plateforme', 'contenu' => 'Bonjour, je n\'arrive pas à me connecter à mon espace établissement depuis hier.', 'lu' => '0'],
        ] as $msg) {
            Message::create($msg);
        }

        foreach ([
            ['contenu' => 'Bienvenue sur la plateforme officielle de la DEEP — METFPA', 'vitesse' => 50, 'couleur_fond' => '#1a6b3c', 'couleur_texte' => '#ffffff', 'date_debut' => $now->copy()->subDays(5), 'date_fin' => $now->copy()->addMonths(2), 'est_actif' => 1],
            ['contenu' => 'Les inscriptions pour l\'année scolaire 2026-2027 sont ouvertes', 'vitesse' => 40, 'couleur_fond' => '#ff8000', 'couleur_texte' => '#ffffff', 'date_debut' => $now->copy()->subDays(1), 'date_fin' => $now->copy()->addMonth(), 'est_actif' => 1],
        ] as $md) {
            MessagesDeroulant::create($md);
        }

        foreach ([
            ['titre' => 'Former des techniciens compétents', 'description' => 'Assurer une formation technique et professionnelle de qualité.'],
            ['titre' => 'Contrôler la qualité de l\'enseignement privé', 'description' => 'Veiller au respect des normes pédagogiques par les établissements privés.'],
            ['titre' => 'Accompagner les établissements', 'description' => 'Apporter un appui technique et administratif aux établissements privés.'],
        ] as $m) {
            Mission::create($m);
        }

        Newsletter::create([
            'titre' => 'Newsletter DEEP - Juin 2026',
            'zone_de_texte' => 'Retrouvez toute l\'actualité de l\'enseignement technique et professionnel privé dans notre newsletter mensuelle.',
        ]);

        Popup::create([
            'titre' => 'Bienvenue sur la plateforme DEEP',
            'message' => 'Découvrez nos nouveaux services en ligne pour simplifier vos démarches administratives.',
            'image' => $this->images[15],
            'boutton_texte' => 'Découvrir',
            'button_lien' => '#',
            'date_debut' => $now->copy()->subDay(),
            'date_fin' => $now->copy()->addMonth(),
            'est_actif' => true,
        ]);

        foreach ([
            ['titre' => 'Réaffectation des établissements zone Nord', 'description' => 'Procédure de réaffectation pour les établissements de la zone Nord.', 'lien' => '#'],
            ['titre' => 'Réaffectation des établissements zone Sud', 'description' => 'Procédure de réaffectation pour les établissements de la zone Sud.', 'lien' => '#'],
        ] as $r) {
            Reaffectation::create($r);
        }

        foreach ([
            ['nom' => 'Konan Affoue', 'prenom' => 'Marie', 'numero' => '+225 07 01 02 03 04', 'date' => $now->copy()->addDays(2)->format('Y-m-d'), 'heure' => '09:00:00', 'motif' => 'Dépôt de dossier d\'agrément', 'fontion_etablissement' => 'Directrice d\'établissement', 'statut' => 'En attente', 'email' => 'marie.konan@example.com'],
            ['nom' => 'Ouattara', 'prenom' => 'Sékou', 'numero' => '+225 07 02 03 04 05', 'date' => $now->copy()->addDays(3)->format('Y-m-d'), 'heure' => '11:30:00', 'motif' => 'Suivi de dossier de transfert', 'fontion_etablissement' => 'Promoteur', 'statut' => 'Confirmé', 'email' => 'sekou.ouattara@example.com'],
            ['nom' => 'Bamba', 'prenom' => 'Awa', 'numero' => '+225 07 03 04 05 06', 'date' => $now->copy()->addDays(5)->format('Y-m-d'), 'heure' => '14:00:00', 'motif' => 'Information sur les procédures', 'fontion_etablissement' => 'Enseignante', 'statut' => 'En attente', 'email' => 'awa.bamba@example.com'],
        ] as $i => $rdv) {
            $m = new RendezVous($rdv);
            $m->id = $i + 1;
            $m->save();
        }

        foreach ([
            ['plateforme' => 'Facebook', 'icone_url' => 'fa fa-facebook-f', 'lien' => 'https://facebook.com/deep.metfpa'],
            ['plateforme' => 'Twitter / X', 'icone_url' => 'fa fa-twitter', 'lien' => 'https://twitter.com/deep_metfpa'],
            ['plateforme' => 'LinkedIn', 'icone_url' => 'fa fa-linkedin-in', 'lien' => 'https://linkedin.com/company/deep-metfpa'],
            ['plateforme' => 'YouTube', 'icone_url' => 'fa fa-youtube', 'lien' => 'https://youtube.com/@deep_metfpa'],
        ] as $rs) {
            ReseauxSociaux::create($rs);
        }

        foreach ([
            ['email' => 'abonne1@example.com', 'actif' => '1'],
            ['email' => 'abonne2@example.com', 'actif' => '1'],
            ['email' => 'abonne3@example.com', 'actif' => '0'],
        ] as $s) {
            Souscripteur::create($s);
        }

        foreach ([
            ['image_url' => $this->images[1], 'titre' => 'Établissements agréés', 'stat' => '120', 'description' => 'Établissements privés agréés sur le territoire national.'],
            ['image_url' => $this->images[5], 'titre' => 'Apprenants formés', 'stat' => '15 000', 'description' => 'Apprenants inscrits dans les établissements privés.'],
            ['image_url' => $this->images[11], 'titre' => 'Filières disponibles', 'stat' => '35', 'description' => 'Filières de formation technique et professionnelle.'],
            ['image_url' => $this->images[16], 'titre' => 'Taux de réussite', 'stat' => '78%', 'description' => 'Taux de réussite moyen aux examens nationaux.'],
        ] as $s) {
            Statistique::create($s);
        }

        foreach ([
            ['titre' => 'Excellence', 'description' => 'Viser l\'excellence dans la formation technique et professionnelle.', 'icone' => 'fa fa-star', 'texte' => 'L\'excellence guide chacune de nos actions.', 'ordre' => 1, 'actif' => true],
            ['titre' => 'Transparence', 'description' => 'Garantir des procédures claires et accessibles à tous.', 'icone' => 'fa fa-eye', 'texte' => 'La transparence est au cœur de notre fonctionnement.', 'ordre' => 2, 'actif' => true],
            ['titre' => 'Innovation', 'description' => 'Moderniser continuellement nos services.', 'icone' => 'fa fa-lightbulb', 'texte' => 'L\'innovation au service des établissements.', 'ordre' => 3, 'actif' => true],
        ] as $v) {
            ValeurEngagement::create($v);
        }

        foreach ([
            ['id' => 1, 'titre' => 'Annuaire des établissements agréés', 'lien' => $this->pdfs[0]],
            ['id' => 2, 'titre' => 'Liste des pièces à fournir', 'lien' => $this->pdfs[1]],
        ] as $a) {
            $id = $a['id'];
            unset($a['id']);
            $m = new Annexe($a);
            $m->id = $id;
            $m->save();
        }

        foreach ([
            ['nom' => 'Yao', 'prenom' => 'Christian', 'email' => 'christian.yao@deep.gouv.ci'],
            ['nom' => 'Diabate', 'prenom' => 'Mariam', 'email' => 'mariam.diabate@deep.gouv.ci'],
            ['nom' => 'Kouame', 'prenom' => 'Eric', 'email' => 'eric.kouame@deep.gouv.ci'],
        ] as $u) {
            Utilisateur::create($u);
        }

        // --- CNCSEP ---
        foreach ([
            ['libelle' => 'Annexe 1', 'titre' => 'Annexe au communiqué CNCSEP n°001', 'description' => 'Liste des établissements concernés.', 'active' => '1'],
            ['libelle' => 'Annexe 2', 'titre' => 'Annexe au communiqué CNCSEP n°002', 'description' => 'Modèle de fiche de renseignement.', 'active' => '1'],
        ] as $a) {
            DocAnnexeCncsep::create($a);
        }

        foreach ([
            ['libelle' => 'Communiqué CNCSEP n°001', 'titre' => 'Session ordinaire 2026 du CNCSEP', 'description' => 'Communiqué relatif à la tenue de la session ordinaire 2026.', 'active' => true],
            ['libelle' => 'Communiqué CNCSEP n°002', 'titre' => 'Calendrier des sessions du CNCSEP', 'description' => 'Publication du calendrier annuel des sessions.', 'active' => true],
        ] as $c) {
            DocCommuniqueCncsep::create($c);
        }

        // --- Autorisations ---
        foreach ([
            ['id' => 1, 'libelle' => 'Annexe demande d\'autorisation - Pièces administratives', 'description' => 'Liste des pièces administratives à fournir.', 'active' => true],
            ['id' => 2, 'libelle' => 'Annexe demande d\'autorisation - Pièces pédagogiques', 'description' => 'Liste des pièces pédagogiques à fournir.', 'active' => true],
        ] as $a) {
            DocAnnexeAutorisation::create($a);
        }

        foreach ([
            ['id' => 1, 'libelle' => 'Communiqué autorisations n°001', 'titre' => 'Liste des établissements autorisés - 1ère vague 2026', 'description' => 'Publication de la première liste des établissements autorisés.', 'active' => true],
            ['id' => 2, 'libelle' => 'Communiqué autorisations n°002', 'titre' => 'Liste des établissements autorisés - 2ème vague 2026', 'description' => 'Publication de la seconde liste des établissements autorisés.', 'active' => true],
        ] as $c) {
            DocCommuniqueAutorisation::create($c);
        }
    }
}
