<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\DirectionsRegionale;

class OrganisationController extends Controller
{
    public function index()
    {
        // ── Données depuis la BDD ──────────────────────────────
        $organisationDB    = Organisation::first();
        $directions_regionales = DirectionsRegionale::all();

        // ── Données statiques (structure interne des services) ─
        $organisation = [
            'direction' => [
                'titre'       => 'Direction des Établissements d\'Enseignement Privés',
                'description' => 'La DEEP est placée sous l\'autorité du Ministère de l\'Éducation Nationale.',
                'directeur'   => 'M. [Nom du Directeur]',
                'contact'     => '+225 XX XX XX XX'
            ],
            'services' => [
                [
                    'nom'         => 'Service des Agréments',
                    'responsable' => 'M. [Nom du Responsable]',
                    'missions'    => [
                        'Instruction des dossiers d\'agrément',
                        'Visites d\'inspection',
                        'Suivi des établissements agréés'
                    ],
                    'icone' => 'fa-certificate'
                ],
                [
                    'nom'         => 'Service des Autorisations',
                    'responsable' => 'M. [Nom du Responsable]',
                    'missions'    => [
                        'Délivrance des autorisations d\'exercer',
                        'Contrôle régulier',
                        'Mise à jour des fichiers'
                    ],
                    'icone' => 'fa-check-circle'
                ],
                [
                    'nom'         => 'Service du Suivi et Contrôle',
                    'responsable' => 'M. [Nom du Responsable]',
                    'missions'    => [
                        'Inspections périodiques',
                        'Évaluations qualité',
                        'Rapports de suivi'
                    ],
                    'icone' => 'fa-search'
                ],
                [
                    'nom'         => 'Service Administratif',
                    'responsable' => 'M. [Nom du Responsable]',
                    'missions'    => [
                        'Gestion des dossiers',
                        'Archivage',
                        'Accueil du public'
                    ],
                    'icone' => 'fa-folder'
                ]
            ],
        ];

        $headerImage = 'https://picsum.photos/seed/organisation/1920/800.jpg';

        return view('organisation.index', compact(
            'organisation',
            'organisationDB',
            'directions_regionales',
            'headerImage'
        ));
    }
}