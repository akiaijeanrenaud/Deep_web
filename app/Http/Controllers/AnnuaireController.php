<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etablissement;
use Illuminate\Support\Facades\Cache;

class AnnuaireController extends Controller
{
    /**
     * Afficher la liste des établissements avec recherche
     */
    public function etablissements(Request $request)
    {
        // Cache des résultats pendant 10 minutes
        $cacheKey = 'etablissements_' . md5(serialize($request->all()));
        
        $result = Cache::remember($cacheKey, 600, function () use ($request) {
            $query = Etablissement::with(['directions_regionale:id,nom_et_prenom']);
            
            if ($request->filled('nom')) {
                $query->where('nom', 'like', '%' . $request->nom . '%');
            }
            if ($request->filled('code')) {
                $query->where('code', 'like', '%' . $request->code . '%');
            }
            if ($request->filled('contact')) {
                $query->where('contact', 'like', '%' . $request->contact . '%');
            }
            
            return $query->orderBy('nom')->paginate(20);
        });
        
        // Récupérer les options pour les filtres (uniquement les champs existants)
        $codes = Etablissement::distinct()->pluck('code')->filter();
        
        return view('annuaire.etablissements', ['etablissements' => $result, 'codes' => $codes]);
    }
    
    /**
     * Afficher le classement avec filtrage
     */
    public function classement(Request $request)
    {
        // Cache des résultats pendant 10 minutes
        $cacheKey = 'classement_' . md5(serialize($request->all()));
        
        $result = Cache::remember($cacheKey, 600, function () use ($request) {
            $query = Etablissement::with(['directions_regionale:id,libelle,chef_lieu']);
            
            // Filtrage par nom d'établissement
            if ($request->filled('search')) {
                $query->where('nom', 'like', '%' . $request->search . '%');
            }
            
            // Filtrage par région (chef_lieu de directions_regionales)
            if ($request->filled('region')) {
                $query->whereHas('directions_regionale', function ($q) use ($request) {
                    $q->where('chef_lieu', 'like', '%' . $request->region . '%');
                });
            }
            
                        
            // Gestion du tri
            $sortBy = $request->get('sort', 'nom');
            switch ($sortBy) {
                case 'name':
                    $query->orderBy('nom');
                    break;
                case 'region':
                    $query->join('directions_regionales', 'etablissements.directions_regionales_id', '=', 'directions_regionales.id')
                          ->orderBy('directions_regionales.chef_lieu')
                          ->select('etablissements.*');
                    break;
                                case 'rank':
                default:
                    $query->orderBy('nom');
                    break;
            }
            
            return $query->paginate(20);
        });
        
        // Récupérer les régions pour le filtre
        $regions = \App\Models\DirectionsRegionale::orderBy('libelle')->pluck('libelle', 'chef_lieu');
        
        // Statistiques pour la section stats
        $stats = [
            'total' => Etablissement::count(),
            'regions' => \App\Models\DirectionsRegionale::count(),
        ];
        
        return view('annuaire.classement', [
            'etablissements' => $result, 
            'regions' => $regions,
            'stats' => $stats
        ]);
    }
    
    /**
     * Afficher la liste des Directions Régionales
     */
    public function listeDr()
    {
        $directionsRegionales = \App\Models\DirectionsRegionale::orderBy('nom_et_prenom')->get();

        
        
        // 2. On met un tableau vide pour FlashInfo pour éviter l'erreur "Not Found"
        // Plus tard, tu pourras remettre \App\Models\TonModele::all() quand tu seras sûr du nom
        $flashInfos = collect();


        // 3. Tes paramètres vides
        $parametres = [];
        
        return view('annuaire.liste-dr', compact('directionsRegionales', 'flashInfos', 'parametres'));
    }

    


}
