<?php

namespace App\Admin\Controllers;

use App\Models\Filiere;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class FiliereController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Filiere';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Filiere());

        $grid->column('id', __('Id'));
        $grid->column('code', __('Code'));
        $grid->column('libelle', __('Libelle'));
        $grid->column('description', __('Description'));
        $grid->column('icone_url', __('Icone url'));
        $grid->column('video_url', __('Video url'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by'));
        $grid->column('diplomes_id', __('Diplomes id'));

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
        $show = new Show(Filiere::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('code', __('Code'));
        $show->field('libelle', __('Libelle'));
        $show->field('description', __('Description'));
        $show->field('icone_url', __('Icone url'));
        $show->field('video_url', __('Video url'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->field('deleted_at', __('Deleted at'));
        $show->field('created_by', __('Created by'));
        $show->field('updated_by', __('Updated by'));
        $show->field('deleted_by', __('Deleted by'));
        $show->field('diplomes_id', __('Diplomes id'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Filiere());

        $form->text('code', __('Code'));
        $form->text('libelle', __('Libelle'));
        $form->text('description', __('Description'));
        $form->text('icone_url', __('Icone url'));
        $form->text('video_url', __('Video url'));
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));
        $form->number('diplomes_id', __('Diplomes id'));

        return $form;
    }
}
