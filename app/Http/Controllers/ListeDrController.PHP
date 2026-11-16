<?php
namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Models\DirectionsRegionale;
use Illuminate\Http\Request;

class ListeDrController extends Controller
{
    public function listeDr(Request $request)
    {
        $query = DirectionsRegionale::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nom_et_prenom', 'like', '%' . $request->search . '%')
                ->orWhere('libelle', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('chef_lieu')) {
            $query->where('chef_lieu', $request->chef_lieu);
        }

        // On renomme en $directions pour ne pas écraser $directions_regionales du ServiceProvider
        $directions = $query->orderBy('chef_lieu')->paginate(15)->withQueryString();

        // On extrait les chef_lieux uniques depuis le modèle
        $chefsLieux = DirectionsRegionale::whereNotNull('chef_lieu')
                        ->where('chef_lieu', '!=', '')
                        ->pluck('chef_lieu')
                        ->unique()
                        ->sort()
                        ->values();

        return view('annuaire.liste-dr', compact('directions', 'chefsLieux'));
    }
}