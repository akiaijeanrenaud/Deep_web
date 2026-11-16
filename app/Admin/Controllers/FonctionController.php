<?php

namespace App\Admin\Controllers;

use App\Models\Fonction;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class FonctionController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Fonction';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Fonction());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));
        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });
        /* $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by')); */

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
        $show = new Show(Fonction::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));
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
        $form = new Form(new Fonction());

        $form->text('titre', __('Titre'));
        $form->text('description', __('Description'));
        /* $form->datetime('created_by', __('Created by'));
        $form->datetime('updated_by', __('Updated by'));
        $form->datetime('deleted_by', __('Deleted by')); */

        return $form;
    }
}
