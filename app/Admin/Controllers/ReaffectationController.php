<?php

namespace App\Admin\Controllers;

use App\Models\Reaffectation;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ReaffectationController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Reaffectation';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Reaffectation());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));
        $grid->column('lien', __('Lien'));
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
        $show = new Show(Reaffectation::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));
        $show->field('lien', __('Lien'));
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
        $form = new Form(new Reaffectation());

        $form->text('titre', __('Titre'));
        $form->text('description', __('Description'));
        $form->text('lien', __('Lien'));
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
