<?php

namespace App\Admin\Controllers;

use App\Models\Etablissement;
use App\Models\DirectionsRegionale;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class EtablissementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Etablissement';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Etablissement());

        // Champ de chargement automatique d'une liste (PDF ou Word)
        $grid->header(function () {
            return view('admin.import-liste-champ', ['type' => 'etablissements', 'libelle' => 'Importer une liste d\'établissements'])->render();
        });

        $grid->column('id', __('Id'));
        $grid->column('code', __('Code'));
        $grid->column('nom', __('Nom'));
        $grid->column('contact', __('Contact'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));
        $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by'));
        $grid->column('directions_regionales_id', __('Directions regionales id'))->display(function ($id) {
            $query = DirectionsRegionale::find($id);
            return $query ? $query->nom : 'Non renseigné';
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
        $show = new Show(Etablissement::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('code', __('Code'));
        $show->field('nom', __('Nom'));
        $show->field('contact', __('Contact'));
        $show->field('directions_regionales_id', __('Directions regionales id'));
        // $show->field('created_at', __('Created at'));
        // $show->field('updated_at', __('Updated at'));
        // $show->field('deleted_at', __('Deleted at'));
        // $show->field('created_by', __('Created by'));
        // $show->field('updated_by', __('Updated by'));
        // $show->field('deleted_by', __('Deleted by'));


        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Etablissement());

        $form->text('code', __('Code'));
        $form->text('nom', __('Nom'));
        $form->text('contact', __('Contact'));
        $form->select('directions_regionales_id', __('Direction Régionale'))
            ->options(DirectionsRegionale::all()->pluck('nom_et_prenom', 'id'))
            ->rules('required');

        return $form;
    }
}
