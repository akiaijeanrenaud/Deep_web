<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use Encore\Admin\Controllers\Dashboard;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;



use App\Models\Activite;
use App\Models\Actualite;
use App\Models\AnneeScolaire;
use App\Models\Annexe;
use App\Models\Caroussel;
use App\Models\Communique;
use App\Models\Concour;
use App\Models\Decision;
use App\Models\Demande;
use App\Models\Diplome;
use App\Models\DirectionsRegionale;
use App\Models\Equipe;
use App\Models\Etablissement;
use App\Models\EtablissementAnnee;
use App\Models\EtablissementsFiliereAnnee;
use App\Models\Examen;
use App\Models\Faq;
use App\Models\Filiere;
use App\Models\Fonction;
use App\Models\LinsExterne;
use App\Models\Mediatheque;
use App\Models\MessagesDeroulant;
use App\Models\Mission;
use App\Models\Newsletter;
use App\Models\Orientation;
use App\Models\Parametre;   
use App\Models\Partenaire;
use App\Models\Passerelle;
use App\Models\Reaffectation;
use App\Models\RendezVous;
use App\Models\ReseauSociaux;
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
use App\Models\DocCommuniqueCncsep;




//use Encore\Admin\Widgets\InfoBox;

//POUR AFFICHER LES MESSAGES INFO
use Illuminate\Support\MessageBag;
use Encore\Admin\Widgets\Box;
use Encore\Admin\Widgets\InfoBox;

//POUR AFFICHER LE CONTEUR DANS LES MESSAGES
use Illuminate\Support\Facades\DB;
use Encore\Admin\Admin;






class HomeController extends Controller
{
    public function index(Content $content)
    {

        //On envoie dans une variable la BD de wampserver
        $Activites          = DB::table('activites');
        $Actualites     = DB::table('actualites');
        $AnneeScolaires        = DB::table('anneescolaire');
        $Annexes     = DB::table('annexe');
        $Caroussels        = DB::table('caroussels');
        $Communiques        = DB::table('communique');
        $Concours   = DB::table('concours');
        $Decisions        = DB::table('decisions');
        $Demandes      = DB::table('demandes');
        $Diplomes = DB::table('diplomes');
        $DirectionsRegionales     = DB::table('directions_regionales');
        $Equipes     = DB::table('equipe');
        $Etablissements     = DB::table('etablissements');
        $EtablissementAnnees     = DB::table('etablissement_annees');
        $EtablissementsFiliereAnnees     = DB::table('etablissementsfiliereannee');
        $Examens     = DB::table('examens');
        $Faqs     = DB::table('faqs');
        $Filieres     = DB::table('filieres');
        $Fonctions     = DB::table('fonction');
        $LiensExternes     = DB::table('liens_externes');
        $Mediatheques     = DB::table('mediatheques');
        $MessagesDeroulants     = DB::table('messagesderoulant');
        $Missions     = DB::table('mission');
        $Newsletters     = DB::table('newsletters');
        $Parametres     = DB::table('parametre');
        $Partenaires     = DB::table('partenaires');
        $Passerelles     = DB::table('passerelle');
        $Reaffectations     = DB::table('reaffectation');
        $RendezVous     = DB::table('rendez_vous');
        $ReseauSociaux     = DB::table('reseausociaux');
        $Resultats     = DB::table('resultat');
        $ResultatExamans     = DB::table('resultatexaman');
        $Souscripteurs     = DB::table('souscripteur');
        $Statistiques     = DB::table('statistique');
        $Textes     = DB::table('texte');
        $Transferts     = DB::table('transfert');
        $TypeDemandes     = DB::table('typedemande');
        $TypeRapports     = DB::table('typerapport');
        $TypeTextes     = DB::table('typetexte');
        $Utilisateurs     = DB::table('utilisateurs');


        $data = [
            'Activites' => $Activites,
            'Actualites'  => $Actualites,
            'AnneeScolaires' => $AnneeScolaires,
            'Annexes' => $Annexes,
            'Caroussels' => $Caroussels,
            'Communiques' => $Communiques,
            'Concours' => $Concours,
            'Decisions' => $Decisions,
            'Demandes' => $Demandes,
            'Diplomes' => $Diplomes,
            'DirectionsRegionales' => $DirectionsRegionales,
            'Etablissements' => $Etablissements,
            'EtablissementAnnees' => $EtablissementAnnees,
            'EtablissementsFiliereAnnees' => $EtablissementsFiliereAnnees,
            'Examens' => $Examens,
            'Faqs' => $Faqs,
            'Filieres' => $Filieres,
            'Fonctions' => $Fonctions,
            'LiensExternes' => $LiensExternes,
            'Mediatheques' => $Mediatheques,
            'MessagesDeroulants' => $MessagesDeroulants,
            'Missions' => $Missions,
            'Newsletters' => $Newsletters,
            'Partenaires' => $Partenaires,
            'Passerelles' => $Passerelles,
            'Reaffectations' => $Reaffectations,
            'RendezVous' => $RendezVous,
            'ReseauSociaux' => $ReseauSociaux,
            'Resultats' => $Resultats,
            'ResultatExamans' => $ResultatExamans,
            'Souscripteurs' => $Souscripteurs,
            'Statistiques' => $Statistiques,
            'Textes' => $Textes,
            'Transferts' => $Transferts,
            'TypeDemandes' => $TypeDemandes,
            'TypeRapports' => $TypeRapports,
            'TypeTextes' => $TypeTextes,
            'Utilisateurs' => $Utilisateurs,
            
        ];


        return $content
            ->title('Tableau de bord')
            /*->description('Description...')
            ->row(Dashboard::title())
             ->row(function (Row $row) {

                $row->column(4, function (Column $column) {
                    $column->append(Dashboard::environment());
                });

                $row->column(4, function (Column $column) {
                    $column->append(Dashboard::extensions());
                });

                $row->column(4, function (Column $column) {
                    $column->append(Dashboard::dependencies());
                });
            }); */
            ->body(view('admin.home', $data));
    }
}
