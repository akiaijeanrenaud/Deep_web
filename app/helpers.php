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

if (!function_exists('actualite_image')) {
    /** URL de l'image d'une actualité (null s'il n'y en a pas). */
    function actualite_image($a): ?string
    {
        $g = $a->galerie;
        if (is_string($g) && $g !== '' && $g[0] === '[') { $g = json_decode($g, true); }
        if (is_array($g)) { $g = collect($g)->filter(fn($x) => is_string($x) && $x !== '')->first(); }
        $f = trim((string) ($g ?: $a->image_url), " \t\n\r\0\x0B\"");
        if ($f === '') { return null; }
        if (preg_match('~^(https?:)?//~i', $f)) { return $f; }
        $f = preg_replace('~^/?(public/)?(uploads/)?~', '', ltrim($f, '/'));
        return url('uploads/' . implode('/', array_map('rawurlencode', explode('/', $f))));
    }
}

if (!function_exists('admin_menu_visible')) {
    /**
     * Visibilité d'une entrée du menu d'administration.
     * - onglet : rôles autorisés et permission liée (voir PermissionsPlateformeSeeder) ;
     * - groupe : visible seulement si au moins un de ses onglets l'est.
     */
    function admin_menu_visible(array $item): bool
    {
        $user = \Encore\Admin\Facades\Admin::user();
        if (!$user) { return false; }

        if (isset($item['children'])) {
            foreach ($item['children'] as $enfant) {
                if (admin_menu_visible($enfant)) { return true; }
            }
            return false;
        }
        return $user->visible(\Illuminate\Support\Arr::get($item, 'roles', []))
            && $user->can(\Illuminate\Support\Arr::get($item, 'permission'));
    }
}
