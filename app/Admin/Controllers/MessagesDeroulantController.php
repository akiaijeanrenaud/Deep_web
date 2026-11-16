<?php

namespace App\Admin\Controllers;

use App\Models\MessagesDeroulant;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class MessagesDeroulantController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'MessagesDeroulant';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new MessagesDeroulant());

        $grid->column('id', __('Id'));
        $grid->column('contenu', __('Contenu'));
        $grid->column('vitesse', __('Vitesse'));
        $grid->column('couleur_fond', __('Couleur fond'));
        $grid->column('couleur_texte', __('Couleur texte'));
        $grid->column('date_debut', __('Date debut'));
        $grid->column('date_fin', __('Date fin'));
        $grid->column('est_actif', __('Est actif'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by'));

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
        $show = new Show(MessagesDeroulant::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('contenu', __('Contenu'));
        $show->field('vitesse', __('Vitesse'));
        $show->field('couleur_fond', __('Couleur fond'));
        $show->field('couleur_texte', __('Couleur texte'));
        $show->field('date_debut', __('Date debut'));
        $show->field('date_fin', __('Date fin'));
        $show->field('est_actif', __('Est actif'));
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
        $form = new Form(new MessagesDeroulant());

        $form->textarea('contenu', __('Contenu'));
        $form->number('vitesse', __('Vitesse'));
        $form->text('couleur_fond', __('Couleur fond'));
        $form->text('couleur_texte', __('Couleur texte'));
        $form->date('date_debut', __('Date debut'))->default(date('Y-m-d'));
        $form->date('date_fin', __('Date fin'))->default(date('Y-m-d'));
        $form->switch('est_actif', __('Est actif'));
        $form->number('created_by', __('Created by'));
        $form->number('updated_by', __('Updated by'));
        $form->number('deleted_by', __('Deleted by'));

        return $form;
    }
}
