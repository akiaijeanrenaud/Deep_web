<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\Paginator;

use App\Models\Activite;
use App\Models\Actualite;
use App\Models\Anneescolaire;
use App\Models\Annexe;
use App\Models\Caroussel;
use App\Models\Carrousel;
use App\Models\Communique;
use App\Models\Concour;
use App\Models\Decision;
use App\Models\Demande;
use App\Models\Diplome;
use App\Models\DirectionsRegionale;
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
use App\Models\Orientation;
use App\Models\Organisation;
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
use App\Models\Domaine;
use App\Models\DocCommuniqueCncsep;
use App\Models\DocAnnexeCncsep;
use App\Models\DocCommuniqueAutorisation;
use App\Models\DocAnnexeAutorisation;



/* use App\Models\Parametreglobaux;
use App\Models\Apropo;
use App\Models\Categories;
use App\Models\Commande_details;
use App\Models\Commandes;
use App\Models\Galerie;
use App\Models\Message;
use App\Models\Paiements;

use App\Models\Produits;
use App\Models\Service;
use App\Models\Video; */


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Fonction txt() : textes modifiables de la page d'accueil
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        // En production, tout passe en HTTPS
        if ($this->app->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        Paginator::useBootstrap();

        if (!Schema::hasTable('activites')) {
            return;
        }
        
        // View Composer pour les flash infos (informations importantes) avec cache
        View::composer('*', function ($view) {
            // Cache des flashInfos pendant 5 minutes
            $flashInfos = Cache::remember('flash_infos_active', 300, function () {
                return Communique::where('flash_info', 1)
                                        ->where('date_publication', '<=', now())
                                        ->orderBy('date_publication', 'desc')
                                        ->get();
            });
            $view->with('flashInfos', $flashInfos);
        });
        
        // Partager la variable $espaces avec toutes les vues

        /* view()->share('espaces', \App\Models\Apropos::all()); */

        /* View::share('apropos', Apropo::all());
        View::share('categories', Categories::all());
        View::share('commande_details', Commande_details::all());
        View::share('commandes', Commandes::all());
        View::share('galerie', Galerie::all());
        View::share('message', Message::all());
        View::share('paiements', Paiements::all());
        View::share('parametreglobaux', Parametreglobaux::all());
        View::share('produits', Produits::all());
        View::share('service', Service::all());
        View::share('video', Video::all()); */




        View::share('activites', Activite::all());
        View::share('actualites', Actualite::all());
        View::share('anneescolaires', Anneescolaire::all());
        View::share('annexes', Annexe::all());
        View::share('carrousels', Carrousel::all());
        View::share('communiques', Communique::all());
        View::share('concours', Concour::all());
        View::share('decisions', Decision::all());
        View::share('demandes', Demande::all());
        View::share('diplomes', Diplome::all());
        View::share('directions_regionales', DirectionsRegionale::all());
        View::share('equipes', Equipe::all());
        View::share('etablissements', Etablissement::all());
        View::share('etablissement_annees', EtablissementAnnee::all());
        View::share('etablissements_filieres', EtablissementsFiliere::all());
        View::share('examens', Examen::all());
        View::share('faqs', Faq::all());
        View::share('filieres', Filiere::all());
        View::share('fonctions', Fonction::all());
        View::share('liens_externe', LiensExterne::all());
        View::share('mediatheque', Mediatheque::all());
        View::share('messages', Message::all());
        View::share('messages_deroulant', MessagesDeroulant::all());
        View::share('missions', Mission::all());
        View::share('newsletter', Newsletter::all());
        View::share('orientations', Orientation::all());
        View::share('organisations', Organisation::all());
        View::share('parametres', Parametre::all());
        View::share('partenaires', Partenaire::all());
        View::share('passerelles', Passerelle::all());
        View::share('popups', Popup::all());
        View::share('reaffectations', Reaffectation::all());
        View::share('rendez_vous', RendezVous::all());
        View::share('reseaux_sociaux', ReseauxSociaux::all());
        View::share('resultats', Resultat::all());
        View::share('resultats_examen', ResultatExaman::all());
        View::share('souscripteurs', Souscripteur::all());
        View::share('statistiques', Statistique::all());
        View::share('textes', Texte::all());
        View::share('transferts', Transfert::all());
        View::share('types_demande', TypeDemande::all());
        View::share('types_rapport', TypeRapport::all());
        View::share('types_texte', TypeTexte::all());
        View::share('domaines', Domaine::all());
        View::share('doc_communique_cncseps', DocCommuniqueCncsep::all());
        View::share('doc_annexe_cncseps', DocAnnexeCncsep::all());
        View::share('doc_communique_autorisations', DocCommuniqueAutorisation::all());
        View::share('doc_annexe_autorisations', DocAnnexeAutorisation::all());


    }

    


}
