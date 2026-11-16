<?php

namespace App\Admin\Controllers;

use App\Models\DocCommuniqueAutorisation;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class DocCommuniqueAutorisationController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Communiqués & Autorisations';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new DocCommuniqueAutorisation());

        $grid->column('id', __('Id'))->sortable();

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
        
        $grid->column('description', __('Description'))->limit(80); // Tronquer si trop long

        $grid->column('active', __('Statut'))->display(function ($active) {
            return $active
                ? '<span class="label label-success">Actif</span>'
                : '<span class="label label-danger">Inactif</span>';
        });

        $grid->filter(function ($filter) {
            $filter->like('titre', 'Rechercher par titre');
            $filter->where(function ($query) {
                $query->where('active', (int) $this->input);
            }, 'Filtrer par statut', 'statut_filtre')->select([
                1 => 'Actif',
                0 => 'Inactif',
            ]);
        });

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(DocCommuniqueAutorisation::findOrFail($id));

        $show->field('id', __('Id'));

        $show->field('libelle', 'Fichier (PDF ou image)')->as(function ($libelle) {
            if ($libelle) {
                $url = url('uploads/' . $libelle);
                $icone = preg_match('/\.(jpe?g|png)$/i', $libelle) ? 'fa-file-image-o' : 'fa-file-pdf-o';
                return "<a href='{$url}' target='_blank' class='btn btn-sm btn-primary'>
                            <i class='fa {$icone}'></i> Télécharger le fichier
                        </a>";
            }
            return 'Aucun fichier disponible';
        })->unescape();

        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));

        $show->field('active', __('Statut'))->as(function ($active) {
            return $active
                ? '<span class="label label-success">Actif</span>'
                : '<span class="label label-danger">Inactif</span>';
        })->unescape();

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new DocCommuniqueAutorisation());

        $form->file('libelle', 'Charger un fichier (PDF, JPG ou PNG)')
            ->uniqueName()->removable()
            ->rules('nullable|mimes:pdf,jpg,jpeg,png|max:10240')
            ->help('Formats acceptés : PDF, JPG ou PNG. Taille maximale : 10 Mo. Choisissez un nouveau fichier pour remplacer l\'actuel.');

        $form->text('titre', __('Titre'))
            ->rules('required|string|max:255')
            ->placeholder('Entrez le titre du communiqué');

        $form->textarea('description', __('Description'))
            ->rules('nullable|string')
            ->rows(4)
            ->placeholder('Entrez une description (optionnel)');

        $form->switch('active', __('Actif'))->default(1);

        return $form;
    }
}