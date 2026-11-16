<?php

namespace App\Admin\Controllers;

use App\Models\EtablissementAnnee;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class EtablissementAnneeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'EtablissementAnnee';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new EtablissementAnnee());

        $grid->column('id', __('Id'));
        $grid->column('etablissement_id', __('Etablissement id'));
        $grid->column('anneescolaire_id', __('Anneescolaire id'));
        $grid->column('type_rapport_id', __('Type rapport id'));
        $grid->column('rapport', __('Rapport'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(EtablissementAnnee::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('etablissement_id', __('Etablissement id'));
        $show->field('anneescolaire_id', __('Anneescolaire id'));
        $show->field('type_rapport_id', __('Type rapport id'));
        $show->field('rapport', __('Rapport'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new EtablissementAnnee());

        $form->number('etablissement_id', __('Etablissement id'));
        $form->number('anneescolaire_id', __('Anneescolaire id'));
        $form->number('type_rapport_id', __('Type rapport id'));
        $form->text('rapport', __('Rapport'));

        return $form;
    }
}
