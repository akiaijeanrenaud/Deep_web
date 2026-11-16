<?php

namespace App\Admin\Controllers;

use App\Models\Organisation;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class OrganisationController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Organisation';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Organisation());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('sous_titre', __('Sous titre'));
        $grid->column('text_instit', __('Text instit'));
        $grid->column('image', __('Image'))->image(url('uploads'), 50, 50);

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
        $show = new Show(Organisation::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('sous_titre', __('Sous titre'));
        $show->field('text_instit', __('Text instit'));
        $show->file('image', __('Image'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Organisation());

        $form->text('titre', __('Titre'));
        $form->text('sous_titre', __('Sous titre'));
        $form->textarea('text_instit', __('Text instit'));
        $form->image('image', __('Image'));

        return $form;
    }
}
