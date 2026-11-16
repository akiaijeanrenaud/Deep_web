<?php

namespace App\Admin\Controllers;

use App\Models\ResultatExaman;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ResultatExamanController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'ResultatExaman';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new ResultatExaman());

        $grid->column('id', __('Id'));
        $grid->column('taux', __('Taux'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('anneescolaires_id', __('Anneescolaires id'));
        $grid->column('diplome', __('Diplome'));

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
        $show = new Show(ResultatExaman::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('taux', __('Taux'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->field('anneescolaires_id', __('Anneescolaires id'));
        $show->field('diplome', __('Diplome'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new ResultatExaman());

        $form->text('taux', __('Taux'));
        $form->number('anneescolaires_id', __('Anneescolaires id'));
        $form->text('diplome', __('Diplome'));

        return $form;
    }
}
