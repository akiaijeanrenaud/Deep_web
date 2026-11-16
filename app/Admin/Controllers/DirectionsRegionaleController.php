<?php

namespace App\Admin\Controllers;

use App\Models\DirectionsRegionale;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class DirectionsRegionaleController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'DirectionsRegionale';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new DirectionsRegionale());

        // Champ de chargement automatique d'une liste (PDF ou Word)
        $grid->header(function () {
            return view('admin.import-liste-champ', ['type' => 'directions-regionales', 'libelle' => 'Importer une liste de directions régionales'])->render();
        });

        $grid->column('id', __('Id'));
        $grid->column('chef_lieu', __('Chef lieu'));
        $grid->column('libelle', __('Libelle'));
        $grid->column('ressort_territorial', __('Ressort territorial'));
        $grid->column('nom_et_prenom', __('Nom de la direction regionale'));
        $grid->column('contact', __('Contact'));
        $grid->column('email', __('Email'));
        /* $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));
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
        $show = new Show(DirectionsRegionale::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('chef_lieu', __('Chef lieu'));
        $show->field('libelle', __('Libelle'));
        $show->field('ressort_territorial', __('Ressort territorial'));
        $show->field('nom_et_prenom', __('Nom de la direction regionale'));
        $show->field('contact', __('Contact'));
        $show->field('email', __('Email'));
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
        $form = new Form(new DirectionsRegionale());

        $form->text('chef_lieu', __('Chef lieu'));
        $form->text('libelle', __('Libelle'));
        $form->text('ressort_territorial', __('Ressort territorial'));
        $form->text('nom_et_prenom', __('Nom de la direction regionale'));
        $form->text('contact', __('Contact'));
        $form->email('email', __('Email'));
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
