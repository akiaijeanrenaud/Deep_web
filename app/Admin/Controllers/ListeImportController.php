<?php

namespace App\Admin\Controllers;

use App\Models\DirectionsRegionale;
use App\Models\Etablissement;
use App\Support\ListeImport;
use Encore\Admin\Layout\Content;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Importation d'une liste (PDF ou Word) dans « Établissements » ou « Directions régionales » :
 * 1) choix du fichier, 2) aperçu des lignes reconnues, 3) confirmation.
 */
class ListeImportController extends Controller
{
    private const TYPES = [
        'etablissements' => [
            'titre'  => 'Importer une liste d\'établissements',
            'retour' => 'etablissements',
            'colonnes' => ['nom' => 'Établissement', 'code' => 'Code', 'dr' => 'Direction régionale', 'contact' => 'Contact'],
            'aide'   => 'Le fichier doit contenir un tableau (ou une ligne par établissement) avec : nom, code, direction régionale, contact. Une ligne d\'en-tête est reconnue automatiquement.',
        ],
        'directions-regionales' => [
            'titre'  => 'Importer une liste de directions régionales',
            'retour' => 'directions-regionales',
            'colonnes' => ['libelle' => 'Direction régionale', 'chef_lieu' => 'Chef-lieu', 'nom_et_prenom' => 'Responsable', 'ressort_territorial' => 'Ressort territorial', 'contact' => 'Contact', 'email' => 'E-mail'],
            'aide'   => 'Le fichier doit contenir un tableau (ou une ligne par direction) avec : direction, chef-lieu, responsable, ressort territorial, contact, e-mail. Une ligne d\'en-tête est reconnue automatiquement.',
        ],
    ];

    private function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        return self::TYPES[$type];
    }

    /** Étape 1 : choix du fichier */
    public function formulaire(Content $content, string $type)
    {
        $c = $this->config($type);
        return $content->title($c['titre'])->description('Chargement automatique depuis un fichier PDF ou Word')
            ->body(view('admin.import-liste', ['type' => $type, 'c' => $c, 'lignes' => null]));
    }

    /** Étape 2 : lecture du fichier et aperçu */
    public function analyser(Request $request, Content $content, string $type)
    {
        $c = $this->config($type);
        $request->validate([
            'fichier' => 'required|file|max:10240',
        ], [
            'fichier.required' => 'Choisissez un fichier PDF ou Word.',
            'fichier.max'      => 'Le fichier dépasse 10 Mo.',
        ]);

        $erreur = null;
        $lignes = [];
        try {
            $brutes = ListeImport::lignes($request->file('fichier'));
            $lignes = $type === 'etablissements' ? ListeImport::etablissements($brutes) : ListeImport::directions($brutes);
            if (!$lignes) {
                $erreur = 'Aucune ligne n\'a été reconnue dans ce fichier. Vérifiez qu\'il contient bien un tableau ou une liste, avec les colonnes attendues.';
            }
        } catch (\Throwable $e) {
            $erreur = $e->getMessage();
        }

        if ($lignes) {
            session(['import_liste_' . $type => $lignes]);
        } else {
            session()->forget('import_liste_' . $type);
        }

        return $content->title($c['titre'])->description('Vérifiez les lignes reconnues avant de les enregistrer')
            ->body(view('admin.import-liste', [
                'type' => $type, 'c' => $c, 'lignes' => $lignes, 'erreur' => $erreur,
                'nomFichier' => $request->file('fichier')->getClientOriginalName(),
            ]));
    }

    /** Étape 3 : enregistrement des lignes cochées */
    public function confirmer(Request $request, string $type)
    {
        $c = $this->config($type);
        $lignes = session('import_liste_' . $type);
        if (!$lignes) {
            admin_toastr('La session a expiré : chargez de nouveau le fichier.', 'warning');
            return redirect(admin_url("import-liste/$type"));
        }

        $choisies = array_map('intval', (array) $request->input('lignes', []));
        $ajoutes = 0;
        foreach ($lignes as $i => $l) {
            if (!in_array($i, $choisies, true) || !empty($l['doublon'])) { continue; }
            if ($type === 'etablissements') {
                Etablissement::create([
                    'nom' => $l['nom'], 'code' => $l['code'], 'contact' => $l['contact'],
                    'directions_regionales_id' => $l['dr_id'],
                ]);
            } else {
                DirectionsRegionale::create([
                    'libelle' => $l['libelle'], 'chef_lieu' => $l['chef_lieu'], 'nom_et_prenom' => $l['nom_et_prenom'],
                    'ressort_territorial' => $l['ressort_territorial'], 'contact' => $l['contact'], 'email' => $l['email'],
                ]);
            }
            $ajoutes++;
        }
        session()->forget('import_liste_' . $type);

        admin_toastr($ajoutes . ' ligne(s) importée(s).', $ajoutes ? 'success' : 'warning');
        return redirect(admin_url($c['retour']));
    }
}
