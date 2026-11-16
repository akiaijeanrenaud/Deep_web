<?php

namespace App\Admin\Controllers;

use App\Models\Actualite;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ActualiteController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Actualite';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Actualite());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));
        $grid->column('contenu', __('Contenu'));
        $grid->column('galerie', __('Galerie'))->image(url('uploads'), 50, 50);
        $grid->column('image_url', __('Image url'));
        $grid->column('date_publication', __('Date publication'));

        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });
        // $grid->column('created_at', __('Created at'));
        // $grid->column('updated_at', __('Updated at'));
        // $grid->column('deleted_at', __('Deleted at'));
        // $grid->column('created_by', __('Created by'));
        // $grid->column('updated_by', __('Updated by'));
        // $grid->column('deleted_by', __('Deleted by'));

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
        $show = new Show(Actualite::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));
        $show->field('contenu', __('Contenu'));
        $show->file('galerie', __('Galerie'));
        $show->field('image_url', __('Image url'));
        $show->field('date_publication', __('Date publication'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->field('deleted_at', __('Deleted at'));
        $show->field('created_by', __('Created by'));
        $show->field('updated_by', __('Updated by'));
        $show->field('deleted_by', __('Deleted by'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Actualite());

        $form->text('titre', __('Titre'));
        $form->text('description', __('Description'));
        $form->textarea('contenu', __('Contenu'));
        $form->image('galerie', "Image de l'actualité (affichée sur la page d'accueil)")->uniqueName();
        $form->text('image_url', 'Image : lien (facultatif, utilisé si aucune image téléversée)');
        $form->date('date_publication', __('Date publication'))->default(date('Y-m-d || H:i:s'));
        // $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
