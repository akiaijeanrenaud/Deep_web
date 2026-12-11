<?php
namespace App\Http\Controllers;

use App\Models\DocCommuniqueCncsep;
use App\Models\Communique;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommuniqueCncsepController extends Controller
{
    public function communique()
    {
        // Documents communiqués actifs
        $doc_communique_cncseps = DocCommuniqueCncsep::where('active', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Flash infos
        $flashInfos = Communique::where('flash_info', 1)
            ->where('date_publication', '<=', now())
            ->orderBy('date_publication', 'desc')
            ->get();

        // Paramètres du site (footer)
        $parametres = \App\Models\Parametre::all();

        return view('cncsep.communique', compact(
            'doc_communique_cncseps',
            'flashInfos',
            'parametres'
        ));
    }

    // Méthode de téléchargement forcé
    public function downloadCommunique($id)
    {
        $doc = DocCommuniqueCncsep::findOrFail($id);
        abort_if(!$doc->active || !$doc->libelle, 404);

        $filePath = \App\Support\FichierPublic::chemin($doc->libelle);

        // PDF, JPG ou PNG : extension et type réels du fichier
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) ?: 'pdf';
        $fileName = (Str::slug($doc->titre) ?: 'document') . '.' . $extension;
        return response()->download($filePath, $fileName);
    }
}