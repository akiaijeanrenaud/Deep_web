<?php

namespace App\Admin\Controllers;

use App\Models\Mission;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class MissionController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Mission';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Mission());

        $grid->column('id', __('Id'));
        $grid->column('titre', __('Titre'));
        $grid->column('image', __('Image'))->image(url('uploads'), 50, 50);
        // $grid->column('image', __('Image'))->image('/images', 50, 50);
        $grid->column('description', __('Description'))->limit(50);
        $grid->column('article', 'Article')->display(function ($v) {
            $texte = trim(strip_tags((string) $v));
            return $texte === '' ? "<span class='text-muted'>—</span>" : e(\Illuminate\Support\Str::limit($texte, 70));
        });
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
        $show = new Show(Mission::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre', __('Titre'));
        $show->field('image', __('Image'));
        $show->field('description', __('Description'));
        $show->field('article', 'Article');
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
        $form = new Form(new Mission());

        $form->text('titre', __('Titre'));
        // $form->image('image', __('Image'));
        // Correction ici : on ajoute move('missions') pour créer un sous-dossier
        $form->image('image', __('Image'))
            ->move('images') 
            ->uniqueName()
            ->removable();
        $form->textarea('description', __('Description'));
        $form->textarea('article', 'Article')->rows(12)
            ->help('Article affiché sur la page « Nos missions », dans la partie Articles. Laissez une ligne vide entre deux paragraphes. Laissez le champ vide pour ne pas publier d\'article.');
        $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
