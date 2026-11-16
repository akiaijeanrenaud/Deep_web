<?php

namespace App\Support;

use Encore\Admin\Grid\Row;

/**
 * Mise en forme commune de tous les tableaux (grids) de l'administration :
 *  - dates et heures au format jj/mm/aaaa HH:mm ;
 *  - chemins d'images affichés sous forme de miniatures.
 *
 * Appliqué après les colonnes, donc sans modifier les contrôleurs.
 */
class GridDisplay
{
    private const DATE = '/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2})(?::(\d{2})(?:\.\d+)?)?)?(?:Z|[+-]\d{2}:?\d{2})?$/';
    private const HEURE = '/^(\d{2}):(\d{2})(?::\d{2})?$/';
    private const IMAGE = '/\.(jpe?g|png|gif|webp|svg|bmp|avif)$/i';

    public static function register(): void
    {
        \Encore\Admin\Grid::init(function (\Encore\Admin\Grid $grid) {
            $grid->rows(function (Row $row) {
                self::traiterLigne($row);
            });
        });
    }

    private static function traiterLigne(Row $row): void
    {
        $donnees = \Closure::bind(function () {
            return $this->data;
        }, $row, Row::class)();

        if (!is_array($donnees)) {
            return;
        }

        foreach ($donnees as $nom => $valeur) {
            if (!is_string($valeur) || $valeur === '' || strpos($valeur, '<') !== false) {
                continue;
            }
            $nouveau = self::date($valeur) ?? self::image($valeur);
            if ($nouveau !== null) {
                $row->column($nom, $nouveau);
            }
        }
    }

    private static function date(string $v): ?string
    {
        $v = trim($v);
        if (preg_match(self::DATE, $v, $m)) {
            if (!checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                return null;
            }
            return sprintf('%02d/%02d/%04d %02d:%02d', $m[3], $m[2], $m[1], $m[4] ?? 0, $m[5] ?? 0);
        }
        if (preg_match(self::HEURE, $v, $m) && (int) $m[1] < 24 && (int) $m[2] < 60) {
            return $m[1] . ':' . $m[2];
        }
        return null;
    }

    private static function image(string $v): ?string
    {
        $brut = trim(html_entity_decode($v, ENT_QUOTES));
        $chemins = [];

        if ($brut !== '' && ($brut[0] === '[' || $brut[0] === '"')) {
            $json = json_decode($brut, true);
            if (is_string($json)) {
                $chemins = [$json];
            } elseif (is_array($json)) {
                $chemins = array_values(array_filter($json, 'is_string'));
            }
        } else {
            $chemins = [$brut];
        }

        if (!$chemins) {
            return null;
        }
        foreach ($chemins as $c) {
            if (!preg_match(self::IMAGE, $c) || strlen($c) > 300) {
                return null;
            }
        }

        $html = array_map(function ($c) {
            if (preg_match('~^(https?:)?//|^data:image~i', $c)) {
                $src = $c;
            } else {
                $c = preg_replace('~^/?(public/)?(uploads/)?~', '', ltrim($c, '/'));
                $src = url('uploads/' . implode('/', array_map('rawurlencode', explode('/', $c))));
            }
            $src = e($src);
            return "<a href='{$src}' target='_blank' rel='noopener' class='grid-thumb'>"
                 . "<img src='{$src}' alt='' loading='lazy' class='img img-thumbnail' "
                 . "onerror=\"this.parentNode.classList.add('is-broken');this.remove()\"></a>";
        }, $chemins);

        return implode(' ', $html);
    }
}
