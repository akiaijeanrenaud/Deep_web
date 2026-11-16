<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Textes de la page d'accueil modifiables depuis l'administration.
 *
 * Dans une vue : {{ txt('hero.titre', 'Texte par défaut') }}
 * Si la clé n'existe pas encore en base, elle y est créée automatiquement avec le texte
 * par défaut : tout nouveau texte ajouté dans la page apparaît donc dans l'administration.
 */
class TexteAccueil extends Model
{
    protected $table = 'textes_accueil';
    protected $fillable = ['cle', 'section', 'libelle', 'valeur'];

    /** Noms lisibles des sections (préfixe de la clé). */
    public const SECTIONS = [
        'topbar'      => 'Barre institutionnelle',
        'nav'         => 'Menu, icônes et liens',
        'flash'       => 'Flash info',
        'page'        => 'Pages du site (libellés communs)',
        'missions'    => 'Page Nos missions',
        'organisation'=> 'Page Organisation',
        'cncsep'      => 'Page CNCSEP',
        'autorisations' => 'Page Autorisations d\'exercer',
        'annuaire'    => 'Pages Annuaire',
        'hero'        => 'Bandeau d\'accueil',
        'services'    => 'Services en ligne',
        'domaines'    => 'Domaines de compétences',
        'chiffres'    => 'Chiffres clés',
        'directrice'  => 'Mot de la Directrice',
        'actualites'  => 'Actualités',
        'partenaires' => 'Partenaires',
        'rdv'         => 'Rendez-vous',
        'bandeau'     => 'Bandeau d\'appel',
        'pied'        => 'Pied de page',
    ];

    private static $cache = null;
    private static $disponible = null;

    public static function nomSection(?string $section): string
    {
        return self::SECTIONS[$section] ?? ucfirst((string) $section);
    }

    public static function lire(string $cle, string $defaut = '', ?string $libelle = null): string
    {
        try {
            if (self::$disponible === null) {
                self::$disponible = Schema::hasTable('textes_accueil');
            }
            if (!self::$disponible) {
                return $defaut;
            }
            if (self::$cache === null) {
                self::$cache = self::query()->pluck('valeur', 'cle')->all();
            }
            if (!array_key_exists($cle, self::$cache)) {
                $section = explode('.', $cle)[0];
                self::query()->firstOrCreate(['cle' => $cle], [
                    'section' => $section,
                    'libelle' => $libelle ?: self::libelleAuto($cle),
                    'valeur'  => $defaut,
                ]);
                self::$cache[$cle] = $defaut;
            }
            return (string) (self::$cache[$cle] ?? '');
        } catch (\Throwable $e) {
            return $defaut; // la page d'accueil ne doit jamais tomber à cause de ces textes
        }
    }

    private static function libelleAuto(string $cle): string
    {
        $parts = explode('.', $cle, 2);
        $reste = str_replace(['_', '.'], ' ', $parts[1] ?? $parts[0]);
        return ucfirst($reste);
    }
}
