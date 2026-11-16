<?php

use App\Models\TexteAccueil;

if (!function_exists('txt')) {
    /**
     * Texte modifiable de la page d'accueil (voir App\Models\TexteAccueil).
     */
    function txt(string $cle, string $defaut = '', ?string $libelle = null): string
    {
        return TexteAccueil::lire($cle, $defaut, $libelle);
    }
}

if (!function_exists('txt_lien')) {
    /**
     * Lien modifiable depuis l'administration (Textes de la page d'accueil).
     * N'accepte que #, un chemin interne, http(s), mailto: et tel: ; sinon renvoie #.
     */
    function txt_lien(string $cle, string $defaut): string
    {
        $v = trim(txt($cle, $defaut));
        return preg_match('~^(#|/|https?://|mailto:|tel:)~i', $v) ? $v : '#';
    }
}

if (!function_exists('txt_icone')) {
    /**
     * Icône Font Awesome modifiable : « fa-phone », « phone » ou « fa-solid fa-phone ».
     */
    function txt_icone(string $cle, string $defaut): string
    {
        $styles = ['fa', 'fas', 'far', 'fab', 'fal', 'fad', 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-duotone'];
        $nettoyer = function ($texte) use ($styles) {
            $out = [];
            foreach (preg_split('/\s+/', trim($texte), -1, PREG_SPLIT_NO_EMPTY) as $t) {
                $t = strtolower($t);
                if (!preg_match('/^[a-z0-9-]+$/', $t)) { continue; }
                if (!in_array($t, $styles, true) && strpos($t, 'fa-') !== 0) { $t = 'fa-' . $t; }
                $out[] = $t;
            }
            return $out;
        };
        $t = $nettoyer(txt($cle, $defaut));
        if (!array_diff($t, $styles)) { $t = $nettoyer($defaut); }
        if (!array_intersect($t, $styles)) { array_unshift($t, 'fa-solid'); }
        return implode(' ', $t);
    }
}

if (!function_exists('txt_choix')) {
    /** Liste de choix modifiable : une ligne par choix, au format « valeur|libellé ». */
    function txt_choix(string $cle, string $defaut): array
    {
        $out = [];
        foreach (preg_split('/\R/', txt($cle, $defaut)) as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') { continue; }
            [$v, $l] = array_pad(explode('|', $ligne, 2), 2, null);
            $out[trim($v)] = trim($l ?? $v);
        }
        return $out;
    }
}
