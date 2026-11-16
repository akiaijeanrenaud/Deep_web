<?php

use Illuminate\Routing\Router;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    $router->get('/', 'HomeController@index')->name('home');

    // Importation d'une liste (PDF ou Word) : établissements et directions régionales
    $router->get('import-liste/{type}', 'ListeImportController@formulaire')->name('import-liste');
    $router->post('import-liste/{type}', 'ListeImportController@analyser')->name('import-liste.analyser');
    $router->post('import-liste/{type}/confirmer', 'ListeImportController@confirmer')->name('import-liste.confirmer');
    
    $router->resource('activites', ActiviteController::class);
    $router->resource('actualites', ActualiteController::class);
    $router->resource('anneescolaires', AnneescolaireController::class);
    $router->resource('annexes', AnnexeController::class);
    $router->resource('caroussels', CarousselController::class);
    $router->resource('carrousels', CarrouselController::class);
    $router->resource('communiques', CommuniqueController::class);
    $router->resource('concours', ConcourController::class);
    $router->resource('decisions', DecisionController::class);
    $router->resource('demandes', DemandeController::class);
    $router->resource('diplomes', DiplomeController::class);
    $router->resource('directions-regionales', DirectionsRegionaleController::class);
    $router->resource('equipes', EquipeController::class);
    $router->resource('etablissements', EtablissementController::class);
    $router->resource('etablissement-annees', EtablissementAnneeController::class);
    $router->resource('etablissements-filieres', EtablissementsFiliereAnneeController::class);
    $router->resource('examens', ExamenController::class);
    $router->resource('faqs', FaqController::class);
    $router->resource('filieres', FiliereController::class);
    $router->resource('fonctions', FonctionController::class);
    $router->resource('liens-externes', LiensExterneController::class);
    $router->resource('mediatheques', MediathequeController::class);
    $router->resource('messages', MessageController::class);
    $router->resource('messages-deroulants', MessagesDeroulantController::class);
    $router->resource('missions', MissionController::class);
    $router->resource('newsletters', NewsletterController::class);
    $router->resource('orientations', OrientationController::class);
    $router->resource('organisations', OrganisationController::class);
    $router->resource('parametres', ParametreController::class);
    $router->resource('textes-accueil', TexteAccueilController::class);
    $router->resource('partenaires', PartenaireController::class);
    $router->resource('passerelles', PasserelleController::class);
    $router->resource('popups', PopupController::class);
    $router->resource('reaffectations', ReaffectationController::class);
    $router->resource('rendez-vous', RendezVousController::class);
    // $router->resource('rendez-vouses', RendezVouController::class);
    $router->resource('reseaux-sociauxes', ReseauxSociauxController::class);
    $router->resource('resultats', ResultatController::class);
    $router->resource('resultat-examen', ResultatExamanController::class);
    $router->resource('souscripteurs', SouscripteurController::class);
    $router->resource('statistiques', StatistiqueController::class);
    $router->resource('textes', TexteController::class);
    $router->resource('transferts', TransfertController::class);
    $router->resource('type-demandes', TypeDemandeController::class);
    $router->resource('type-rapports', TypeRapportController::class);
    $router->resource('type-textes', TypeTexteController::class);
    $router->resource('utilisateurs', UtilisateurController::class);
    $router->resource('domaines', DomaineController::class);
    $router->resource('doc-communique-cncseps', DocCommuniqueCncsepController::class);
    $router->resource('doc-annexe-cncseps', DocAnnexeCncsepController::class);
    $router->resource('doc-communique-autorisations', DocCommuniqueAutorisationController::class);
    $router->resource('doc-annexe-autorisations', DocAnnexeAutorisationController::class);

});
