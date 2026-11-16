<?php

namespace App\Http\Controllers;

use App\Models\Communique;
use Illuminate\Support\Str;

/**
 * Téléchargement du fichier (PDF, image…) joint à un communiqué (table « communique »).
 */
class CommuniqueFichierController extends Controller
{
    public function telecharger($id)
    {
        $communique = Communique::findOrFail($id);
        abort_if(blank($communique->fichier), 404, 'Aucun fichier pour ce communiqué.');

        $racine = realpath(public_path('uploads'));
        $chemin = realpath(public_path('uploads/' . ltrim($communique->fichier, '/')));

        // Le fichier doit exister et rester dans public/uploads
        abort_unless($racine && $chemin && is_file($chemin) && strpos($chemin, $racine) === 0, 404, 'Fichier introuvable.');

        $extension = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
        $nom = Str::slug($communique->titre ?: 'communique') ?: 'communique';

        return response()->download($chemin, $nom . ($extension ? '.' . $extension : ''));
    }
}
