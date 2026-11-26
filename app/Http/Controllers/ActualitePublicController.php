<?php

namespace App\Http\Controllers;

use App\Models\Actualite;

/**
 * Pages publiques « Actualités » : liste complète (table « actualites ») et détail d'une actualité.
 */
class ActualitePublicController extends Controller
{
    /** Actualités publiées (date de publication passée ou absente), les plus récentes d'abord. */
    private function publiees()
    {
        return Actualite::where(function ($q) {
                $q->whereNull('date_publication')->orWhere('date_publication', '<=', now());
            })
            ->orderByRaw('COALESCE(date_publication, created_at) DESC');
    }

    public function index()
    {
        $vedette = $this->publiees()->first();

        $requete = $this->publiees();
        if ($vedette) {
            $requete->where('id', '!=', $vedette->id);
        }
        $actualites = $requete->paginate(9);

        return view('actualites.index', compact('vedette', 'actualites'));
    }

    public function show($id)
    {
        $actualite = $this->publiees()->findOrFail($id);
        $autres = $this->publiees()->where('id', '!=', $actualite->id)->limit(5)->get();

        return view('actualites.show', compact('actualite', 'autres'));
    }
}
