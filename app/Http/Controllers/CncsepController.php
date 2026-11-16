<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Communique;

class CncsepController extends Controller
{
    /**
     * Afficher la page principale CNCSEP
     */
    public function index()
    {
        $communiques = Communique::where('categorie', 'cncsep')
                                ->where('flash_info', 0)
                                ->orderBy('date_publication', 'desc')
                                ->limit(5)
                                ->get();
        
        return view('cncsep.index', compact('communiques'));
    }
    
    /**
     * Afficher les communiqués CNCSEP
     */
    public function communique()
    {
        $communiques = Communique::where('categorie', 'cncsep')
                                ->orderBy('date_publication', 'desc')
                                ->paginate(10);
        
        return view('cncsep.communique', compact('communiques'));
    }
    
    /**
     * Afficher les documents annexes CNCSEP
     */
    public function documents()
    {
        // Récupérer les documents de type "document_annexe" pour la catégorie CNCSEP
        $doc_annexe_cncseps = Communique::where('categorie', 'cncsep_document')
                               ->orderBy('date_publication', 'desc')
                               ->paginate(10);
        
        // Récupérer les flash infos
        $flashInfos = Communique::where('flash_info', 1)
                            ->where('date_publication', '<=', now())
                            ->orderBy('date_publication', 'desc')
                            ->get();

        // Les carrousels sont déjà partagés globalement via AppServiceProvider
        
        // Récupérer les paramètres pour le footer
        $parametres = \App\Models\Parametre::first() ? collect([\App\Models\Parametre::first()]) : collect();
        
        return view('cncsep.documents', compact('doc_annexe_cncseps', 'flashInfos', 'parametres'));
    }

    /**
     * Télécharger un document annexe
     */
    public function downloadAnnexe($id)
    {
        $doc = Communique::findOrFail($id);
        
        abort_if(!$doc->fichier, 404, 'Document non disponible');

        $filePath = public_path('uploads/' . $doc->fichier);
        
        abort_unless(file_exists($filePath), 404, 'Fichier introuvable.');

        $fileName = \Illuminate\Support\Str::slug($doc->titre ?? 'document') . '.' . 
                    pathinfo($doc->fichier, PATHINFO_EXTENSION);

        return response()->download($filePath, $fileName);
    }
}
