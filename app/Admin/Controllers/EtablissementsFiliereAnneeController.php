<?php

namespace App\Admin\Controllers;

use App\Models\EtablissementsFiliere;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class EtablissementsFiliereAnneeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'EtablissementsFiliere';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new EtablissementsFiliere());

        $grid->column('id_etabfilieres', __('Id etabfilieres'));
        $grid->column('etablissements_id', __('Etablissements id'));
        $grid->column('filieres_id', __('Filieres id'));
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
        $show = new Show(EtablissementsFiliere::findOrFail($id));

        $show->field('id_etabfilieres', __('Id etabfilieres'));
        $show->field('etablissements_id', __('Etablissements id'));
        $show->field('filieres_id', __('Filieres id'));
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
        $form = new Form(new EtablissementsFiliere());

        $form->number('etablissements_id', __('Etablissements id'));
        $form->number('filieres_id', __('Filieres id'));
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
