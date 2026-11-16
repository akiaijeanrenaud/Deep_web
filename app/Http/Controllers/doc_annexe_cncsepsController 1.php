<?php
namespace App\Http\Controllers;

use App\Models\DocAnnexeCncsep;
use App\Models\Communique;
use Illuminate\Support\Str;

class DocAnnexeCncsepController extends Controller
{
    // ✅ Renommé communique() → documents()
    public function documents()
    {
        $doc_annexe_cncseps = DocAnnexeCncsep::where('active', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $flashInfos = Communique::where('flash_info', 1)
            ->where('date_publication', '<=', now())
            ->orderBy('date_publication', 'desc')
            ->get();

        $parametres = \App\Models\Parametre::all();

        // ✅ Collection vide si pas de carrousel
        $carrousels = collect();

        return view('cncsep.documents', compact(
            'doc_annexe_cncseps',
            'flashInfos',
            'parametres',
            'carrousels'   // ✅ ajouté
        ));
    }

    public function downloadAnnexe($id)
    {
        $doc = DocAnnexeCncsep::findOrFail($id);
        abort_if(!$doc->active || !$doc->libelle, 404);

        $filePath = public_path('uploads/' . $doc->libelle);
        abort_unless(file_exists($filePath), 404, 'Fichier introuvable.');

        $fileName = Str::slug($doc->titre) . '.pdf';
        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}