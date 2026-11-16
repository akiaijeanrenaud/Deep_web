<?php
namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Models\DirectionsRegionale;
use Illuminate\Http\Request;

class EtablissementController extends Controller
{
    public function etablissements(Request $request)
    {
        $query = Etablissement::with('directions_regionale')->whereNull('deleted_at');

        // Recherche par nom, code ou contact (formulaire de la page d'accueil : ?search=...)
        if ($request->filled('search')) {
            $terme = trim($request->search);
            $query->where(function ($q) use ($terme) {
                $q->where('nom', 'like', '%' . $terme . '%')
                  ->orWhere('code', 'like', '%' . $terme . '%')
                  ->orWhere('contact', 'like', '%' . $terme . '%');
            });
        }
        // Filtre par direction régionale (chef-lieu)
        if ($request->filled('region')) {
            $query->whereHas('directions_regionale', function ($q) use ($request) {
                $q->where('chef_lieu', $request->region);
            });
        }

        $etablissements = $query->orderBy('nom')->paginate(20)->withQueryString();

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

    public function listeDr(Request $request)
    {
        $directions = DirectionsRegionale::orderBy('chef_lieu')->get();

        return view('annuaire.etablissements', compact('directions'));
    }
}