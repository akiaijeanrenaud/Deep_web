<?php

namespace App\Support;

/**
 * Résolution sécurisée d'un fichier téléversé : il doit exister et rester dans public/uploads.
 */
class FichierPublic
{
    public static function chemin(?string $relatif): string
    {
        $racine = realpath(public_path('uploads'));
        $chemin = $relatif ? realpath(public_path('uploads/' . ltrim($relatif, '/\\'))) : false;

        abort_unless(
            $racine && $chemin && is_file($chemin) && strpos($chemin, $racine . DIRECTORY_SEPARATOR) === 0,
            404,
            'Fichier introuvable.'
        );

        return $chemin;
    }
}
