<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\MissionsController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\CncsepController;
use App\Http\Controllers\CommuniqueCncsepController;
use App\Http\Controllers\AutorisationsController;
use App\Http\Controllers\AnnuaireController;
use App\Http\Controllers\DocAnnexeCncsepController;
use App\Models\Communique;
use Illuminate\Support\Facades\View;

use App\Http\Controllers\ListeDrController;
use App\Http\Controllers\EtablissementController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // Récupérer les communiqués flash info actifs
    $flashInfos = Communique::where('flash_info', 1)
                            ->where('date_publication', '<=', now())
                            ->orderBy('date_publication', 'desc')
                            ->get();
    
    // Récupérer les messages déroulants
    $messagesDeroulant = \App\Models\MessagesDeroulant::orderBy('created_at', 'desc')->get();
    
    // Actualités publiées (table « actualites »), les plus récentes d'abord
    $actualites = \App\Models\Actualite::where(function ($q) {
                        $q->whereNull('date_publication')->orWhere('date_publication', '<=', now());
                    })
                    ->orderByRaw('COALESCE(date_publication, created_at) DESC')
                    ->limit(7)
                    ->get();

    return view('index', compact('flashInfos', 'messagesDeroulant', 'actualites'));
    // return view('welcome');
});

// Téléchargement du fichier (PDF ou image) d'un communiqué
Route::get('/communiques/{id}/telecharger', [\App\Http\Controllers\CommuniqueFichierController::class, 'telecharger'])
    ->whereNumber('id')
    ->name('communiques.telecharger');

// Actualités : liste complète et détail (table « actualites »)
Route::get('/actualites', [\App\Http\Controllers\ActualitePublicController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{id}', [\App\Http\Controllers\ActualitePublicController::class, 'show'])->whereNumber('id')->name('actualites.show');

// Route pour la soumission du formulaire de rendez-vous
Route::post('/rendez-vous', [RendezVousController::class, 'store'])->name('rendez-vous.store');

// Middleware pour les routes web
Route::middleware('web')->group(function () {
    // Routes pour les missions
    Route::get('/nos-missions', [MissionsController::class, 'index'])->name('missions.index');
    Route::get('/nos-missions/{id}', [MissionsController::class, 'article'])->whereNumber('id')->name('missions.article');

    // Routes pour l'organisation
    Route::get('/organisation-deep', [OrganisationController::class, 'index'])->name('organisation.index');

    // Routes pour le CNCSEP
    Route::get('/cncsep', [CncsepController::class, 'index'])->name('cncsep.index');

    // Routes pour les communiqués CNCSEP
    Route::prefix('cncsep')->name('cncsep.')->group(function () {
        
        Route::get('/communique', [CommuniqueCncsepController::class, 'communique'])
            ->name('communique');           // <- page liste des communiqués

        Route::get('/communique/download/{id}', [CommuniqueCncsepController::class, 'downloadCommunique'])
            ->name('communique.download');   // <- téléchargement des communiqués
    });

    // Route pour le téléchargement des annexes (legacy, basé sur Communique)
    Route::get('/annexe/download/{id}', [CncsepController::class, 'downloadAnnexe'])
        ->name('communique.annexe.download');

    // Route pour les communiqués ET LE téléchargement des communiqués
    Route::get('/cncsep/communique', [CommuniqueCncsepController::class, 'communique'])
        ->name('cncsep.communique');

    Route::get('/communique/download/{id}', [CommuniqueCncsepController::class, 'downloadCommunique'])
        ->name('communique.download');




    // Route pour les documents ET LE téléchargement des documents annexes
    // Route::get('/cncsep/documents', [CncsepController::class, 'documents'])->name('cncsep.documents');

    // Route::get('/cncsep/communique1', [CncsepController::class, 'communique1']);
    // Route::get('/cncsep/communique1', function () {return view('cncsep.communique1');});

    Route::get('/cncsep/documents', [DocAnnexeCncsepController::class, 'documents'])
     ->name('cncsep.documents');

    Route::get('/cncsep/annexe/download/{id}', [DocAnnexeCncsepController::class, 'downloadAnnexe'])
     ->name('annexe.download');
    







    // Routes pour les autorisations
    Route::get('/autorisations', [AutorisationsController::class, 'index'])->name('autorisations.index');
    Route::get('/autorisations/communique', [AutorisationsController::class, 'communique'])->name('autorisations.communique');
    Route::get('/autorisations/documents', [AutorisationsController::class, 'documents'])->name('autorisations.documents');
    Route::get('/autorisations/communique/telecharger/{id}', [AutorisationsController::class, 'download'])->whereNumber('id')->name('autorisations.communique.download');
    Route::get('/autorisations/documents/telecharger/{id}', [AutorisationsController::class, 'downloadAnnexe'])->whereNumber('id')->name('autorisations.annexe.download');
    Route::get('/communique/download/{id}', [AutorisationsController::class, 'download'])->name('communique.download');

    // Routes pour l'annuaire
    Route::get('/annuaire/etablissements', [AnnuaireController::class, 'etablissements'])->name('annuaire.etablissements');
    Route::get('/annuaire/classement', [AnnuaireController::class, 'classement'])->name('annuaire.classement');
    Route::get('/annuaire/liste-dr', [AnnuaireController::class, 'listeDr'])->name('annuaire.liste-dr');



    // ✅ Route établissements — pointe vers EtablissementController
    // Route::get('/annuaire/etablissements', [EtablissementController::class, 'Etablissement'])->name('annuaire.etablissements');
    Route::get('/annuaire/etablissements', [EtablissementController::class, 'etablissements'])->name('annuaire.etablissements');

    

    Route::get('/annuaire/liste-dr', [ListeDrController::class, 'listeDr'])
        ->name('annuaire.liste-dr');
    });

/* Route::post('/contact', [ContactController::class, 'store']);
/* Route::post('/contact', [ContactController::class, 'store'])->name('contact.store'); */
