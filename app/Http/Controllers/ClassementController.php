<?php
namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Models\DirectionsRegionale;
use Illuminate\Http\Request;

class AnnuaireController extends Controller
{
    public function etablissements(Request $request)
    {
        $etablissements = Etablissement::with('directions_regionale')
            ->whereNull('deleted_at')
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        /* $regions = DirectionsRegionale::orderBy('chef_lieu')
            ->pluck('chef_lieu', 'chef_lieu'); */
            
            // ✅ Après - récupère chef_lieu comme valeur ET comme libellé affiché
            $regions = DirectionsRegionale::orderBy('chef_lieu')
                ->whereNotNull('chef_lieu')
                ->where('chef_lieu', '!=', '')
                ->pluck('chef_lieu')
                ->unique();

        return view('annuaire.etablissements', compact('etablissements', 'regions'));
    }

    public function classement(Request $request)
    {
        $query = Etablissement::with('directions_regionale')
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('region')) {
            $query->whereHas('directions_regionale', function ($q) use ($request) {
                $q->where('chef_lieu', $request->region);
            });
        }

        $etablissements = $query->orderBy('nom')->paginate(20)->withQueryString();

        // ✅ Corrigé ici
        $regions = DirectionsRegionale::orderBy('chef_lieu')
                        ->whereNotNull('chef_lieu')
                        ->where('chef_lieu', '!=', '')
                        ->pluck('chef_lieu')
                        ->unique();

        return view('annuaire.classement', compact('etablissements', 'regions'));
    }

    public function listeDr(Request $request)
    {
        $directions = DirectionsRegionale::orderBy('chef_lieu')->get();

        return view('annuaire.liste-dr', compact('directions'));
    }
}