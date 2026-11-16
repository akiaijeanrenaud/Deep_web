<?php

namespace App\Admin\Controllers;

use App\Models\TexteAccueil;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class TexteAccueilController extends AdminController
{
    protected $title = "Textes, icônes et liens du site";

    protected function grid()
    {
        $grid = new Grid(new TexteAccueil());

        $grid->model()->orderBy('section')->orderBy('id');
        $grid->disableExport();
        $grid->paginate(50);

        $grid->filter(function ($filter) {
            $filter->disableIdFilter();
            $filter->equal('section', 'Section')->select(TexteAccueil::SECTIONS);
            $filter->like('libelle', 'Élément');
            $filter->like('valeur', 'Texte');
        });

        $grid->column('section', 'Section')->display(function ($v) {
            return TexteAccueil::nomSection($v);
        })->label('success')->sortable();
        $grid->column('libelle', 'Élément');
        $grid->column('cle', 'Clé technique')->display(function ($v) {
            return '<code>' . e($v) . '</code>';
        });
        // Modification directe dans le tableau (clic sur le texte)
        $grid->column('valeur', 'Texte affiché')->editable('textarea');
        $grid->column('apercu', 'Aperçu')->display(function () {
            $cle = (string) $this->cle;
            $val = trim((string) $this->valeur);
            if (preg_match('/(_|\.)icone\d*$/', $cle)) {
                return "<a href='https://fontawesome.com/search?ic=free&o=r' target='_blank' rel='noopener'><i class='fa fa-search'></i> Choisir une icône</a>";
            }
            if (strpos($cle, 'lien') !== false && preg_match('~^https?://~i', $val)) {
                return "<a href='" . e($val) . "' target='_blank' rel='noopener'><i class='fa fa-external-link'></i> Tester le lien</a>";
            }
            return '';
        });
        $grid->column('updated_at', 'Modifié le')->display(function ($v) {
            return $v ? \Illuminate\Support\Carbon::parse($v)->format('d/m/Y H:i') : '';
        });

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(TexteAccueil::findOrFail($id));

        $show->field('section', 'Section')->as(function ($v) {
            return TexteAccueil::nomSection($v);
        });
        $show->field('libelle', 'Élément');
        $show->field('cle', 'Clé technique');
        $show->field('valeur', 'Texte affiché');
        $show->field('created_at', 'Créé le');
        $show->field('updated_at', 'Modifié le');

        return $show;
    }

    protected function form()
    {
        $form = new Form(new TexteAccueil());

        if ($form->isCreating()) {
            $form->text('cle', 'Clé technique')
                ->rules('required|regex:/^[a-z0-9_]+(\.[a-z0-9_]+)+$/|unique:textes_accueil,cle')
                ->help('Identifiant utilisé dans la page, ex. : hero.titre (lettres minuscules, chiffres et _ ; section et élément séparés par un point). Un texte n\'apparaît sur la page que si cette clé est appelée dans le code de la page.');
            $form->select('section', 'Section')->options(TexteAccueil::SECTIONS)
                ->help('Laissez vide pour la déduire de la clé.');
        } else {
            $form->display('cle', 'Clé technique');
            $form->select('section', 'Section')->options(TexteAccueil::SECTIONS);
        }
        $form->text('libelle', 'Élément')->rules('required|max:191')
            ->help('Nom lisible, pour vous repérer dans la liste.');
        $form->textarea('valeur', 'Texte affiché')->rows(5)
            ->help('Texte affiché tel quel sur la page d\'accueil. Pour une icône (clé finissant par « icone »), saisissez un nom Font Awesome, ex. : fa-phone. Pour un lien (clé contenant « lien »), saisissez une adresse : https://…, /chemin, #ancre, mailto: ou tel:. Les chiffres clés sont des nombres entiers. Les listes de choix du rendez-vous : une ligne par choix, au format valeur|libellé.');

        $form->saving(function (Form $form) {
            if (!$form->section && $form->cle) {
                $form->section = explode('.', $form->cle)[0];
            }
        });

        return $form;
    }
}
