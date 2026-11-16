<?php

namespace App\Admin\Controllers;

use App\Models\Caroussel;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class CarousselController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Caroussel';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Caroussel());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));
        $grid->column('image_url', __('Image url'))->image(url('uploads'), 50, 50);
        $grid->column('lien_action', __('Lien action'));
        $grid->column('ordre', __('Ordre'));
        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });
        /*$grid->column('deleted_at', __('Deleted at'))->default(date('Y-m-d H:i:s'));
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
        $show = new Show(Caroussel::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));
        $show->file('image_url', __('Image url'));
        $show->field('lien_action', __('Lien action'));
        $show->field('ordre', __('Ordre'));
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
        $form = new Form(new Caroussel());

        $form->text('titre', __('Titre'));
        $form->text('description', __('Description'));
        $form->image('image_url', __('Image url'));
        $form->text('lien_action', __('Lien action'));
        $form->text('ordre', __('Ordre'));
        // $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
