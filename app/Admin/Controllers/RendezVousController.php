<?php

namespace App\Admin\Controllers;

use App\Models\RendezVous;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class RendezVousController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'RendezVous';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new RendezVous());

        $grid->column('id', __('Id'));
        $grid->column('nom', __('Nom'));
        $grid->column('prenom', __('Prenom'));
        $grid->column('numero', __('Numero'));
        $grid->column('date', __('Date'));
        $grid->column('heure', __('Heure'));
        $grid->column('motif', __('Motif'));
        $grid->column('fontion_etablissement', __('Fontion etablissement'));
        $grid->column('statut', __('Statut'));
        $grid->column('email', __('Email'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));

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
        $show = new Show(RendezVous::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('nom', __('Nom'));
        $show->field('prenom', __('Prenom'));
        $show->field('numero', __('Numero'));
        $show->field('date', __('Date'));
        $show->field('heure', __('Heure'));
        $show->field('motif', __('Motif'));
        $show->field('fontion_etablissement', __('Fontion etablissement'));
        $show->field('statut', __('Statut'));
        $show->field('email', __('Email'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->field('deleted_at', __('Deleted at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new RendezVous());

        $form->text('nom', __('Nom'));
        $form->text('prenom', __('Prenom'));
        $form->text('numero', __('Numero'));
        $form->datetime('date', __('Date'))->default(date('Y-m-d H:i:s'));
        $form->datetime('heure', __('Heure'))->default(date('Y-m-d H:i:s'));
        $form->text('motif', __('Motif'));
        $form->text('fontion_etablissement', __('Fontion etablissement'));
        $form->text('statut', __('Statut'));
        $form->email('email', __('Email'));

        return $form;
    }
}
