<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocCommuniqueAutorisation;
use App\Models\DocAnnexeAutorisation;

class AutorisationsController extends Controller
{
    /**
     * Afficher la page principale des autorisations d'exercer
     */
    public function index()
    {
        $communiques = DocCommuniqueAutorisation::where('active', 1)
                                ->orderBy('id', 'desc')
                                ->limit(5)
                                ->get();
        
        return view('autorisations.index', compact('communiques'));
    }
    
    /**
     * Afficher les communiqués autorisations
     */
    public function communique()
    {
        $doc_communique_autorisations = DocCommuniqueAutorisation::where('active', 1)
                                                                ->orderBy('id', 'desc')
                                                                ->paginate(10);
        
        return view('autorisations.communique', compact('doc_communique_autorisations'));
    }
    
    /**
     * Afficher les documents annexes autorisations
     */
    public function documents()
    {
        $doc_annexe_autorisations = DocAnnexeAutorisation::where('active', 1)
                               ->orderBy('id', 'desc')
                               ->paginate(10);
        
        return view('autorisations.documents', compact('doc_annexe_autorisations'));
    }
    
    /**
     * Télécharger un communiqué PDF
     */
    public function download($id)
    {
        $communique = DocCommuniqueAutorisation::findOrFail($id);
        abort_if(!$communique->active || !$communique->libelle, 404, 'Fichier non trouvé');
        $filePath = \App\Support\FichierPublic::chemin($communique->libelle);
        
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) ?: 'pdf';
        return response()->download($filePath, (\Illuminate\Support\Str::slug($communique->titre) ?: 'document') . '.' . $extension);
    }
    /**
     * Télécharger une annexe d'autorisation (PDF, JPG ou PNG)
     */
    public function downloadAnnexe($id)
    {
        $annexe = DocAnnexeAutorisation::findOrFail($id);
        abort_if(!$annexe->active || !$annexe->libelle, 404, 'Fichier non trouvé');

        $filePath = \App\Support\FichierPublic::chemin($annexe->libelle);

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) ?: 'pdf';
        $nom = (\Illuminate\Support\Str::slug($annexe->titre) ?: 'annexe') . '.' . $extension;

        return response()->download($filePath, $nom);
    }
}