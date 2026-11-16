<?php

namespace App\Admin\Controllers;

use App\Models\Equipe;
use App\Models\Fonction;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class EquipeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Equipe';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Equipe());

        // $grid->column('id', __('Id'));
        $grid->column('nom', __('Nom'));
        $grid->column('image_url', __('Image url'))->image(url('uploads'), 50, 50);
        $grid->column('fonctions_id', __('Fonctions id'))->display(function ($id) {
            $query = Fonction::find($id);
            return $query ? $query->titre : 'Nom renseigné';
        });;;
        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });
        /* $grid->column('deleted_at', __('Deleted at'));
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
        $show = new Show(Equipe::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('nom', __('Nom'));
        $show->file('image_url', __('Image url'));
        $show->field('fonctions_id', __('Fonctions id'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        /* $show->field('deleted_at', __('Deleted at'));
        $show->field('created_by', __('Created by'));
        $show->field('updated_by', __('Updated by'));
        $show->field('deleted_by', __('Deleted by')); */

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Equipe());

        $form->text('nom', __('Nom'));
        $form->image('image_url', __('Image url'));
        $form->select('fonctions_id', __('Fonctions id'))->options(Fonction::all()->pluck('titre', 'id'));
        // $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
