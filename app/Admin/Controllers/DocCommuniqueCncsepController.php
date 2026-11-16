<?php
namespace App\Admin\Controllers;

use App\Models\DocCommuniqueCncsep;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Illuminate\Support\Str;

class DocCommuniqueCncsepController extends AdminController
{
    /**
     * Titre de la ressource courante.
     *
     * @var string
     */
    protected $title = 'Communiqués CNCSEP';

    /**
     * Construction du tableau de liste (Grid).
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new DocCommuniqueCncsep());

        $grid->column('id', __('Id'));

        // Affichage du PDF sous forme de lien cliquable
        $grid->column('libelle', 'Fichier (PDF ou image)')->display(function ($libelle) {
            if ($libelle) {
                $url = url('uploads/' . $libelle);
                $icone = preg_match('/\.(jpe?g|png)$/i', $libelle) ? 'fa-file-image-o' : 'fa-file-pdf-o';
                return "<a href='{$url}' target='_blank' class='btn btn-xs btn-primary'>
                            <i class='fa {$icone}'></i> Voir le fichier
                        </a>";
            }
            return '<span class="label label-default">Aucun fichier</span>';
        });

        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));

        // Affichage du statut avec un badge coloré
        $grid->column('active', __('Statut'))->display(function ($active) {
            return $active
                ? '<span class="label label-success">Actif</span>'
                : '<span class="label label-danger">Inactif</span>';
        });

        // Filtres de recherche
        $grid->filter(function ($filter) {
            $filter->like('titre', 'Rechercher par titre');
            $filter->where(function ($query) {
                $query->where('active', (int) $this->input);
            }, 'Filtrer par statut', 'statut_filtre')->select([
                1 => 'Actif',
                0 => 'Inactif',
            ]);
        });



        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });

        

        return $grid;
    }

    /**
     * Construction de la vue détail (Show).
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(DocCommuniqueCncsep::findOrFail($id));

        $show->field('id', __('Id'));

        // Affichage du lien de téléchargement du PDF
        $show->field('libelle', 'Fichier (PDF ou image)')->as(function ($libelle) {
            if ($libelle) {
                $url = url('uploads/' . $libelle);
                $icone = preg_match('/\.(jpe?g|png)$/i', $libelle) ? 'fa-file-image-o' : 'fa-file-pdf-o';
                return "<a href='{$url}' target='_blank' class='btn btn-sm btn-primary'>
                            <i class='fa {$icone}'></i> Télécharger le fichier
                        </a>";
            }
            return 'Aucun fichier disponible';
        })->unescape(); // Indispensable pour autoriser le rendu HTML

        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));

        // Affichage lisible du statut
        $show->field('active', __('Statut'))->as(function ($active) {
            return $active ? 'Actif' : 'Inactif';
        });

        return $show;
    }

    /**
     * Construction du formulaire (Form).
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new DocCommuniqueCncsep());

        // Champ upload limité aux fichiers PDF
        $form->file('libelle', 'Charger un fichier (PDF, JPG ou PNG)')
            ->uniqueName()->removable()
            ->rules('nullable|mimes:pdf,jpg,jpeg,png|max:10240')
            ->help('Formats acceptés : PDF, JPG ou PNG. Taille maximale : 10 Mo. Choisissez un nouveau fichier pour remplacer l\'actuel.');

        $form->text('titre', __('Titre'))
            ->rules('required|max:255')
            ->placeholder('Entrez le titre du communiqué');

        // Textarea pour une meilleure saisie de la description
        $form->textarea('description', __('Description'))
            ->rows(4)
            ->placeholder('Entrez une description (optionnel)');

        $form->switch('active', __('Actif'));

        return $form;
    }


    





}