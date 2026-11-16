<?php

namespace App\Support;

use App\Models\DirectionsRegionale;
use App\Models\Etablissement;
use Illuminate\Http\UploadedFile;

/**
 * Lecture d'un fichier Word (.docx) ou PDF contenant une liste d'établissements ou de
 * directions régionales, et préparation des lignes à importer.
 *
 * - Word : les tableaux sont lus ligne par ligne ; à défaut, chaque paragraphe est une ligne.
 * - PDF  : utilise la bibliothèque smalot/pdfparser si elle est installée ; sinon une lecture
 *          simplifiée (PDF contenant du vrai texte, pas une image scannée).
 */
class ListeImport
{
    private const SEPARATEURS = '/\t|\s{2,}|;|\|/u';

    /* ======================================================================
       1. Lecture du fichier -> lignes de cellules
       ====================================================================== */

    /** @return array<int, array<int, string>> */
    public static function lignes(UploadedFile $fichier): array
    {
        $ext = strtolower($fichier->getClientOriginalExtension());
        if ($ext === 'docx') {
            return self::docx($fichier->getRealPath());
        }
        if ($ext === 'pdf') {
            return self::pdf($fichier->getRealPath());
        }
        if ($ext === 'doc') {
            throw new \RuntimeException("Le format Word ancien (.doc) n'est pas lisible : ouvrez le fichier dans Word et enregistrez-le au format .docx.");
        }
        throw new \RuntimeException('Format non pris en charge : utilisez un fichier PDF ou Word (.docx).');
    }

    private static function docx(string $chemin): array
    {
        if (!class_exists(\ZipArchive::class)) {
            throw new \RuntimeException("L'extension PHP « zip » est nécessaire pour lire les fichiers Word.");
        }
        $zip = new \ZipArchive();
        if ($zip->open($chemin) !== true) {
            throw new \RuntimeException("Le fichier Word est illisible ou corrompu.");
        }
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        if (!$xml) {
            throw new \RuntimeException("Le fichier ne ressemble pas à un document Word (.docx).");
        }

        $dom = new \DOMDocument();
        $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xp = new \DOMXPath($dom);
        $xp->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $texteDe = function (\DOMNode $noeud) use ($xp) {
            $t = '';
            foreach ($xp->query('.//w:t | .//w:tab | .//w:br', $noeud) as $n) {
                $t .= $n->nodeName === 'w:t' ? $n->textContent : ' ';
            }
            return trim(preg_replace('/\s+/u', ' ', $t));
        };

        $lignes = [];
        $corps = $xp->query('/w:document/w:body')->item(0);
        if (!$corps) {
            return [];
        }
        foreach ($corps->childNodes as $enfant) {
            if ($enfant->nodeName === 'w:tbl') {
                foreach ($xp->query('.//w:tr', $enfant) as $tr) {
                    $cellules = [];
                    foreach ($xp->query('./w:tc', $tr) as $tc) {
                        $cellules[] = $texteDe($tc);
                    }
                    if (array_filter($cellules, 'strlen')) {
                        $lignes[] = $cellules;
                    }
                }
            } elseif ($enfant->nodeName === 'w:p') {
                $t = '';
                foreach ($xp->query('.//w:t | .//w:tab', $enfant) as $n) {
                    $t .= $n->nodeName === 'w:t' ? $n->textContent : "\t";
                }
                $t = trim($t);
                if ($t !== '') {
                    $lignes[] = self::decouper($t);
                }
            }
        }
        return $lignes;
    }

    private static function pdf(string $chemin): array
    {
        if (class_exists(\Smalot\PdfParser\Parser::class)) {
            $texte = (new \Smalot\PdfParser\Parser())->parseFile($chemin)->getText();
        } else {
            $texte = self::pdfTexteSimple(file_get_contents($chemin));
        }
        if (mb_strlen(trim($texte)) < 15) {
            throw new \RuntimeException("Le texte de ce PDF n'a pas pu être lu (PDF scanné ou encodage particulier). Enregistrez la liste au format Word (.docx) et réessayez.");
        }
        $lignes = [];
        foreach (preg_split('/\R/u', $texte) as $l) {
            $l = trim($l);
            if ($l !== '') {
                $lignes[] = self::decouper($l);
            }
        }
        return $lignes;
    }

    /** Lecture simplifiée d'un PDF : flux Flate + opérateurs de texte courants (Tj, TJ, Td). */
    private static function pdfTexteSimple(string $pdf): string
    {
        $sortie = '';
        preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf, $flux);
        foreach ($flux[1] as $brut) {
            $contenu = @gzuncompress($brut);
            if ($contenu === false) { $contenu = @gzinflate(substr($brut, 2)); }
            if ($contenu === false) { $contenu = $brut; }
            if (strpos($contenu, 'BT') === false) { continue; }

            $re = '~\[(?:[^\]\\\\]|\\\\.)*\]\s*TJ|\((?:[^()\\\\]|\\\\.)*\)\s*(?:Tj|\'|")|(-?\d*\.?\d+)\s+(-?\d*\.?\d+)\s+T[dD]|T\*|\bET\b~s';
            preg_match_all($re, $contenu, $m, PREG_SET_ORDER);
            foreach ($m as $t) {
                $op = $t[0];
                if ($op === 'ET' || $op === 'T*') { $sortie .= "\n"; continue; }
                if (isset($t[2]) && $t[2] !== '' && preg_match('/T[dD]$/', $op)) {
                    $sortie .= abs((float) $t[2]) > 0.5 ? "\n" : "\t";
                    continue;
                }
                if ($op[0] === '[') {
                    preg_match_all('~\(((?:[^()\\\\]|\\\\.)*)\)|(-?\d+\.?\d*)~', $op, $parts, PREG_SET_ORDER);
                    foreach ($parts as $p) {
                        if (isset($p[2]) && $p[2] !== '' && (float) $p[2] < -200) { $sortie .= ' '; }
                        elseif (isset($p[1]) && $p[1] !== '') { $sortie .= self::pdfChaine($p[1]); }
                    }
                } elseif ($op[0] === '(') {
                    preg_match('~^\(((?:[^()\\\\]|\\\\.)*)\)~s', $op, $p);
                    $sortie .= self::pdfChaine($p[1] ?? '');
                }
            }
        }
        return $sortie;
    }

    private static function pdfChaine(string $s): string
    {
        $s = preg_replace_callback('/\\\\([0-7]{1,3}|.)/s', function ($m) {
            $c = $m[1];
            if (ctype_digit($c)) { return chr(octdec($c) & 255); }
            return ['n' => "\n", 'r' => "\r", 't' => "\t", 'b' => '', 'f' => ''][$c] ?? $c;
        }, $s);
        return mb_convert_encoding($s, 'UTF-8', 'Windows-1252');
    }

    private static function decouper(string $ligne): array
    {
        return array_values(array_filter(array_map('trim', preg_split(self::SEPARATEURS, $ligne)), 'strlen'));
    }

    /* ======================================================================
       2. Analyse : établissements
       ====================================================================== */

    /** @return array<int, array{nom:string,code:?string,contact:?string,dr_id:?int,dr:?string,doublon:bool}> */
    public static function etablissements(array $lignes): array
    {
        $drs = DirectionsRegionale::all();
        $trouveDr = function (string $cellule) use ($drs) {
            $c = mb_strtolower(trim($cellule));
            if ($c === '') { return null; }
            foreach ($drs as $d) {
                foreach ([$d->chef_lieu, $d->libelle] as $v) {
                    if ($v && mb_strtolower(trim($v)) === $c) { return $d; }
                }
            }
            return null;
        };
        $existants = Etablissement::pluck('nom')->map(fn($n) => self::norme($n))->flip();

        $cartes = self::entete($lignes, [
            'nom'     => '/(nom|[ée]tab|d[ée]nom|[ée]cole|institut|centre)/iu',
            'code'    => '/code/iu',
            'contact' => '/(contact|t[ée]l|phone|mobile|cell)/iu',
            'dr'      => '/(direction|r[ée]gion|\bdr\b|ville|chef)/iu',
        ]);
        [$entete, $lignes] = [$cartes['carte'], $cartes['lignes']];

        $resultat = [];
        foreach ($lignes as $cells) {
            $nom = $code = $contact = $dr = null;
            if ($entete) {
                $nom = $cells[$entete['nom'] ?? -1] ?? null;
                $code = $cells[$entete['code'] ?? -1] ?? null;
                $contact = $cells[$entete['contact'] ?? -1] ?? null;
                $dr = $cells[$entete['dr'] ?? -1] ?? null;
            } else {
                $cells = self::sansNumero($cells);
                $reste = [];
                foreach ($cells as $c) {
                    if ($contact === null && self::estTelephone($c)) { $contact = $c; }
                    elseif ($dr === null && $trouveDr($c)) { $dr = $c; }
                    elseif ($code === null && self::estCode($c)) { $code = $c; }
                    else { $reste[] = $c; }
                }
                usort($reste, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
                $nom = $reste[0] ?? null;
                if ($nom && count($cells) === 1 && $contact === null && preg_match('/^(.*?)[\s,;:–-]+(\+?[\d][\d\s.\-()\/]{7,})$/u', $nom, $mm)) {
                    $nom = trim($mm[1]); $contact = trim($mm[2]);
                }
            }
            $nom = $nom ? trim($nom) : '';
            if (mb_strlen($nom) < 3 || self::estEnteteOuNumero($nom)) { continue; }

            $drModele = $dr ? $trouveDr($dr) : null;
            $resultat[] = [
                'nom' => $nom,
                'code' => $code ? trim($code) : null,
                'contact' => $contact ? trim($contact) : null,
                'dr_id' => $drModele->id ?? null,
                'dr' => $drModele ? ($drModele->chef_lieu ?: $drModele->libelle) : ($dr ?: null),
                'doublon' => $existants->has(self::norme($nom)),
            ];
        }
        return $resultat;
    }

    /* ======================================================================
       3. Analyse : directions régionales
       ====================================================================== */

    /** @return array<int, array{libelle:?string,chef_lieu:?string,nom_et_prenom:?string,ressort_territorial:?string,contact:?string,email:?string,doublon:bool}> */
    public static function directions(array $lignes): array
    {
        $existants = DirectionsRegionale::all()->map(fn($d) => self::norme($d->libelle . '|' . $d->chef_lieu))->flip();

        $cartes = self::entete($lignes, [
            'email'               => '/(mail|courriel)/iu',
            'contact'             => '/(t[ée]l|contact|phone|mobile)/iu',
            'ressort_territorial' => '/(ressort|territoire|zone|couverture)/iu',
            'chef_lieu'           => '/(chef|ville|localit)/iu',
            'nom_et_prenom'       => '/(respons|directeur|directrice|nom|pr[ée]nom)/iu',
            'libelle'             => '/(direction|libell|\bdr\b|d[ée]signation|r[ée]gion)/iu',
        ]);
        [$entete, $lignes] = [$cartes['carte'], $cartes['lignes']];

        $resultat = [];
        foreach ($lignes as $cells) {
            $o = ['libelle' => null, 'chef_lieu' => null, 'nom_et_prenom' => null, 'ressort_territorial' => null, 'contact' => null, 'email' => null];
            if ($entete) {
                foreach ($entete as $champ => $i) { $o[$champ] = $cells[$i] ?? null; }
            } else {
                $cells = self::sansNumero($cells);
                $reste = [];
                foreach ($cells as $c) {
                    if ($o['email'] === null && filter_var($c, FILTER_VALIDATE_EMAIL)) { $o['email'] = $c; }
                    elseif ($o['contact'] === null && self::estTelephone($c)) { $o['contact'] = $c; }
                    else { $reste[] = $c; }
                }
                foreach (['libelle', 'chef_lieu', 'nom_et_prenom', 'ressort_territorial'] as $i => $champ) {
                    $o[$champ] = $reste[$i] ?? null;
                }
            }
            $o = array_map(fn($v) => $v !== null ? trim($v) : null, $o);
            $cle = $o['libelle'] ?: $o['chef_lieu'];
            if (!$cle || mb_strlen($cle) < 3 || self::estEnteteOuNumero($cle)) { continue; }
            $o['doublon'] = $existants->has(self::norme($o['libelle'] . '|' . $o['chef_lieu']));
            $resultat[] = $o;
        }
        return $resultat;
    }

    /* ======================================================================
       Outils
       ====================================================================== */

    /**
     * Repère la ligne d'en-tête (au moins deux colonnes reconnues) et renvoie la correspondance
     * champ => numéro de colonne, ainsi que les lignes de données qui suivent.
     */
    private static function entete(array $lignes, array $motifs): array
    {
        foreach (array_slice($lignes, 0, 8, true) as $idx => $cells) {
            $carte = [];
            foreach ($cells as $i => $c) {
                foreach ($motifs as $champ => $motif) {
                    if (!isset($carte[$champ]) && preg_match($motif, $c) && mb_strlen($c) <= 60) { $carte[$champ] = $i; break; }
                }
            }
            if (count($carte) >= 2) {
                return ['carte' => $carte, 'lignes' => array_slice($lignes, $idx + 1)];
            }
        }
        return ['carte' => null, 'lignes' => $lignes];
    }

    private static function sansNumero(array $cells): array
    {
        if ($cells && preg_match('/^\d{1,4}[.)]?$/', trim($cells[0]))) { array_shift($cells); }
        return array_values($cells);
    }

    private static function estTelephone(string $c): bool
    {
        return (bool) preg_match('/^\+?\d[\d\s.\-()\/]{7,}$/', trim($c));
    }

    private static function estCode(string $c): bool
    {
        $c = trim($c);
        return mb_strlen($c) <= 15 && preg_match('/\d/', $c) && preg_match('/^[A-Za-z0-9][A-Za-z0-9\/\-.]*$/', $c) && !self::estTelephone($c);
    }

    private static function estEnteteOuNumero(string $t): bool
    {
        return (bool) preg_match('/^(liste|tableau|page|n°|n o|num[ée]ro|total)\b/iu', trim($t)) || preg_match('/^\d+$/', trim($t));
    }

    private static function norme(?string $s): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $s)));
    }
}
