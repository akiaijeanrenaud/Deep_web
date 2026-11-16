<?php

namespace App\Admin\Controllers;

// use App\Models\RendezVou;
use App\Models\RendezVous;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class RendezVouController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'RendezVou';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new RendezVou());

        $grid->column('id', __('Id'));
        $grid->column('nom', __('Nom'));
        $grid->column('prenom', __('Prenom'));
        $grid->column('numero', __('Numero'));
        $grid->column('email', __('email'));
        $grid->column('date', __('Date'));
        $grid->column('heure', __('Heure'));
        $grid->column('motif', __('Motif'));
        $grid->column('fontion_etablissement', __('Fontion etablissement'));
        $grid->column('statut', __('Statut'));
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
        $show = new Show(RendezVou::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('nom', __('Nom'));
        $show->field('prenom', __('Prenom'));
        $show->field('numero', __('Numero'));
        $show->field('email', __('Email'));
        $show->field('date', __('Date'));
        $show->field('heure', __('Heure'));
        $show->field('motif', __('Motif'));
        $show->field('fontion_etablissement', __('Fontion etablissement'));
        $show->field('statut', __('Statut'));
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
        $form = new Form(new RendezVou());

        $form->text('nom', __('Nom'));
        $form->text('prenom', __('Prenom'));
        $form->text('numero', __('Numero'));
        $form->email('email', __('Email'));
        $form->date('date', __('Date'))->default(date('Y-m-d'));
        $form->time('heure', __('Heure'))->default(date('H:i:s'));
        $form->text('motif', __('Motif'));
        $form->text('fontion_etablissement', __('Fontion etablissement'));
        $form->text('statut', __('Statut'));

        return $form;
    }
}
