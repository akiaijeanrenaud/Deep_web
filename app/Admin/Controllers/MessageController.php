<?php

namespace App\Admin\Controllers;

use App\Models\Message;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class MessageController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Message';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Message());

        $grid->column('id', __('Id'));
        $grid->column('nom_expediteur', __('Nom expediteur'));
        $grid->column('email_expediteur', __('Email expediteur'));
        $grid->column('sujet', __('Sujet'));
        $grid->column('contenu', __('Contenu'));
        $grid->column('lu', __('Lu'));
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
        $show = new Show(Message::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('nom_expediteur', __('Nom expediteur'));
        $show->field('email_expediteur', __('Email expediteur'));
        $show->field('sujet', __('Sujet'));
        $show->field('contenu', __('Contenu'));
        $show->field('lu', __('Lu'));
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
        $form = new Form(new Message());

        $form->text('nom_expediteur', __('Nom expediteur'));
        $form->text('email_expediteur', __('Email expediteur'));
        $form->text('sujet', __('Sujet'));
        $form->text('contenu', __('Contenu'));
        $form->text('lu', __('Lu'));
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
