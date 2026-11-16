<?php

namespace App\Admin\Controllers;

use App\Models\Carrousel;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class CarrouselController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Carrousel (Accueil)';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Carrousel());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('description', __('Description'));
        $grid->column('image_url', __('Image'))->image(url('uploads'), 80, 50);
        $grid->column('active', __('Actif'))->switch();
        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });
        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });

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
        $show = new Show(Carrousel::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('description', __('Description'));
        $show->image('image_url', __('Image'));
        $show->field('active', __('Actif'));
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
        $form = new Form(new Carrousel());

        $form->text('titre', __('Titre'))->rules('required');
        $form->textarea('description', __('Description'));
        $form->image('image_url', __('Image'))->uniqueName()->rules('required');
        $form->switch('active', __('Actif'))->default(true);

        return $form;
    }
}
