<?php

namespace App\Admin\Controllers;

use App\Models\Communique;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class CommuniqueController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Communique';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Communique());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('fichier', __('Fichier'));
        $grid->column('categorie', __('Categorie'));
        $grid->column('date_publication', __('Date publication'));
        $grid->column('flash_info', __('Flash info'));
        /* $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by')); */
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
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Communique::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->file('fichier', __('Fichier'));
        $show->field('categorie', __('Categorie'));
        $show->field('date_publication', __('Date publication'));
        $show->field('flash_info', __('Flash info'));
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
        $form = new Form(new Communique());

        $form->text('titre', __('Titre'));
        $form->file('fichier', __('Fichier'))->uniqueName()
            ->rules('nullable|mimes:pdf,jpg,jpeg,png|max:10240')
            ->help('PDF, JPG ou PNG, 10 Mo maximum.');
        $form->text('categorie', __('Categorie'));
        $form->date('date_publication', __('Date publication'))->default(date('Y-m-d'));
        $form->switch('flash_info', __('Flash info'));
        /* $form->number('created_by', __('Created by'));
        $form->number('updated_by', __('Updated by'));
        $form->number('deleted_by', __('Deleted by')); */

        return $form;
    }
}
