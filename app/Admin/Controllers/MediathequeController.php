<?php

namespace App\Admin\Controllers;

use App\Models\Mediatheque;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class MediathequeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Mediatheque';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Mediatheque());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('categorie', __('Categorie'));
        $grid->column('media_url', __('Media url'));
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
        $show = new Show(Mediatheque::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('categorie', __('Categorie'));
        $show->field('media_url', __('Media url'));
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
        $form = new Form(new Mediatheque());

        $form->text('titre', __('Titre'));
        $form->text('categorie', __('Categorie'));
        $form->file('media_url', 'Média (image, vidéo ou document)')->uniqueName()->removable()
            ->rules('nullable|mimes:jpeg,png,jpg,gif,webp,svg,mp4,webm,mov,pdf|max:102400')
            ->help('Image, vidéo (MP4, WebM, MOV) ou PDF. 100 Mo max. Choisissez un nouveau fichier pour remplacer l\'actuel.');
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
