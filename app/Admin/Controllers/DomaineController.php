<?php

namespace App\Admin\Controllers;

use App\Models\Domaine;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class DomaineController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Domaine';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Domaine());

        $grid->column('id', __('Id'));
        $grid->column('titre_demande_agrement', __('Titre demande agrement'));
        $grid->column('sous_titre_demande_agrement', __('Sous titre demande agrement'));
        $grid->column('contenu_demande_agrement', __('Contenu demande agrement'));
        $grid->column('icon_demande_agrement', __('Icon demande agrement'))->image(url('uploads'), 50, 50);
        $grid->column('icon_maj_contact_etab', __('Icon maj contact etab'))->image(url('uploads'), 50, 50);
        $grid->column('titre_maj_contact_etab', __('Titre maj contact etab'));
        $grid->column('sous_titre_maj_contact_etab', __('Sous titre maj contact etab'));
        $grid->column('contenu_maj_contact_etab', __('Contenu maj contact etab'));
        $grid->column('icon_autorisation_exercer', __('Icon autorisation exercer'))->image(url('uploads'), 50, 50);
        $grid->column('titre_autorisation_exercer', __('Titre autorisation exercer'));
        $grid->column('sous_titre_autorisation_exercer', __('Sous titre autorisation exercer'));
        $grid->column('contenu_autorisation_exercer', __('Contenu autorisation exercer'));
        $grid->column('icon_transfert_report', __('Icon transfert report'))->image(url('uploads'), 50, 50);
        $grid->column('titre_transfert_report', __('Titre transfert report'));
        $grid->column('sous_titre_transfert_report', __('Sous titre transfert report'));
        $grid->column('contenu_transfert_report', __('Contenu transfert report'));
        $grid->column('icon_recueil_capacite', __('Icon recueil capacite'))->image(url('uploads'), 50, 50);
        $grid->column('titre_recueil_capacite', __('Titre recueil capacite'));
        $grid->column('sous_titre_recueil_capacite', __('Sous titre recueil capacite'));
        $grid->column('contenu_recueil_capacite', __('Contenu recueil capacite'));
        $grid->column('icon_edition_decision', __('Icon edition decision'))->image(url('uploads'), 50, 50);
        $grid->column('titre_edition_decision', __('Titre edition decision'));
        $grid->column('sous_titre_edition_decision', __('Sous titre edition decision'));
        $grid->column('contenu_edition_decision', __('Contenu edition decision'));


        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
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
        $show = new Show(Domaine::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('titre_demande_agrement', __('Titre demande agrement'));
        $show->field('sous_titre_demande_agrement', __('Sous titre demande agrement'));
        $show->field('contenu_demande_agrement', __('Contenu demande agrement'));
        $show->file('icon_demande_agrement', __('Icon demande agrement'));
        $show->file('icon_maj_contact_etab', __('Icon maj contact etab'));
        $show->field('titre_maj_contact_etab', __('Titre maj contact etab'));
        $show->field('sous_titre_maj_contact_etab', __('Sous titre maj contact etab'));
        $show->field('contenu_maj_contact_etab', __('Contenu maj contact etab'));
        $show->file('icon_autorisation_exercer', __('Icon autorisation exercer'));
        $show->field('titre_autorisation_exercer', __('Titre autorisation exercer'));
        $show->field('sous_titre_autorisation_exercer', __('Sous titre autorisation exercer'));
        $show->field('contenu_autorisation_exercer', __('Contenu autorisation exercer'));
        $show->file('icon_transfert_report', __('Icon transfert report'));
        $show->field('titre_transfert_report', __('Titre transfert report'));
        $show->field('sous_titre_transfert_report', __('Sous titre transfert report'));
        $show->field('contenu_transfert_report', __('Contenu transfert report'));
        $show->file('icon_recueil_capacite', __('Icon recueil capacite'));
        $show->field('titre_recueil_capacite', __('Titre recueil capacite'));
        $show->field('sous_titre_recueil_capacite', __('Sous titre recueil capacite'));
        $show->field('contenu_recueil_capacite', __('Contenu recueil capacite'));
        $show->file('icon_edition_decision', __('Icon edition decision'));
        $show->field('titre_edition_decision', __('Titre edition decision'));
        $show->field('sous_titre_edition_decision', __('Sous titre edition decision'));
        $show->field('contenu_edition_decision', __('Contenu edition decision'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Domaine());

        $form->text('titre_demande_agrement', __('Titre demande agrement'));
        $form->text('sous_titre_demande_agrement', __('Sous titre demande agrement'));
        $form->textarea('contenu_demande_agrement', __('Contenu demande agrement'));
        $form->image('icon_demande_agrement', __('Icon demande agrement'));
        $form->image('icon_maj_contact_etab', __('Icon maj contact etab'));
        $form->text('titre_maj_contact_etab', __('Titre maj contact etab'));
        $form->text('sous_titre_maj_contact_etab', __('Sous titre maj contact etab'));
        $form->textarea('contenu_maj_contact_etab', __('Contenu maj contact etab'));
        $form->image('icon_autorisation_exercer', __('Icon autorisation exercer'));
        $form->text('titre_autorisation_exercer', __('Titre autorisation exercer'));
        $form->text('sous_titre_autorisation_exercer', __('Sous titre autorisation exercer'));
        $form->textarea('contenu_autorisation_exercer', __('Contenu autorisation exercer'));
        $form->image('icon_transfert_report', __('Icon transfert report'));
        $form->text('titre_transfert_report', __('Titre transfert report'));
        $form->text('sous_titre_transfert_report', __('Sous titre transfert report'));
        $form->textarea('contenu_transfert_report', __('Contenu transfert report'));
        $form->image('icon_recueil_capacite', __('Icon recueil capacite'));
        $form->text('titre_recueil_capacite', __('Titre recueil capacite'));
        $form->text('sous_titre_recueil_capacite', __('Sous titre recueil capacite'));
        $form->textarea('contenu_recueil_capacite', __('Contenu recueil capacite'));
        $form->image('icon_edition_decision', __('Icon edition decision'));
        $form->text('titre_edition_decision', __('Titre edition decision'));
        $form->text('sous_titre_edition_decision', __('Sous titre edition decision'));
        $form->textarea('contenu_edition_decision', __('Contenu edition decision'));

        return $form;
    }
}
