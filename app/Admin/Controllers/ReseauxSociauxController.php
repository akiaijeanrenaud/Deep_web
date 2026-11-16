<?php

namespace App\Admin\Controllers;

use App\Models\ReseauxSociaux;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ReseauxSociauxController extends AdminController
{
    protected $title = 'Réseaux sociaux (pied de page)';

    /** Plateformes affichées dans le pied de page du site. */
    private const PLATEFORMES = [
        'Facebook' => 'Facebook',
        'YouTube'  => 'YouTube',
        'TikTok'   => 'TikTok',
    ];

    private const ICONES = [
        'facebook' => 'fab fa-facebook-f',
        'youtube'  => 'fab fa-youtube',
        'tiktok'   => 'fab fa-tiktok',
    ];

    protected function grid()
    {
        $grid = new Grid(new ReseauxSociaux());

        $grid->column('id', __('Id'));
        $grid->column('plateforme', 'Plateforme')->display(function ($v) {
            $cle = strtolower($v);
            $icone = 'fa-share-alt';
            foreach (['facebook' => 'fa-facebook', 'youtube' => 'fa-youtube-play', 'tiktok' => 'fa-music'] as $k => $i) {
                if (strpos($cle, $k) !== false) { $icone = $i; }
            }
            return "<i class='fa {$icone}'></i> " . e($v);
        });
        $grid->column('lien', 'Lien')->display(function ($v) {
            if (!$v) {
                return "<span class='label label-warning'>Non renseigné (icône masquée)</span>";
            }
            return "<a href='" . e($v) . "' target='_blank' rel='noopener'>" . e($v) . "</a>";
        });
        $grid->column('created_at', 'Créé le');
        $grid->column('updated_at', 'Modifié le');

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(ReseauxSociaux::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('plateforme', 'Plateforme');
        $show->field('lien', 'Lien');
        $show->field('created_at', 'Créé le');
        $show->field('updated_at', 'Modifié le');

        return $show;
    }

    protected function form()
    {
        $form = new Form(new ReseauxSociaux());

        $form->select('plateforme', 'Plateforme')->options(self::PLATEFORMES)->rules('required')
            ->help('Seules les icônes Facebook, YouTube et TikTok sont affichées dans le pied de page.');
        $form->url('lien', 'Lien du compte')->rules('required|url|max:500')
            ->help('Adresse complète, ex. : https://www.facebook.com/votre-page. Un clic sur l\'icône ouvre ce lien.');

        $form->saving(function (Form $form) {
            $cle = strtolower((string) $form->plateforme);
            $form->icone_url = self::ICONES[$cle] ?? 'fa fa-share-alt';
        });

        return $form;
    }
}
