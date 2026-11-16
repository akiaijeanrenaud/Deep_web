<?php

namespace App\Admin\Controllers;

use App\Models\Parametre;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ParametreController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Parametre';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Parametre());

        $grid->column('id', __('Id'));
        $grid->column('mot_du_directeur', __('Mot du directeur'));
        $grid->column('image_directeur', __('Image directeur'))->image(url('uploads'), 50, 50);
        $grid->column('qui_somme_nous', __('Qui somme nous'));
        $grid->column('histoires', __('Histoires'));
        $grid->column('a_propos', __('A propos'));
        $grid->column('contacts', __('Contacts'));
        $grid->column('image_video', __('Image video'));
        /* $grid->column('image_video', __('Image ou Vidéo'))->display(function ($value) {
            if (!$value) return '<span class="label label-default">Aucun fichier</span>';

            $url = asset('uploads/' . $value);
            $extension = strtolower(pathinfo($value, PATHINFO_EXTENSION));

            $videoExtensions = ['mp4', 'avi', 'mkv', 'webm'];

            if (in_array($extension, $videoExtensions)) {
                return '<a href="' . $url . '" target="_blank">
                            <span class="label label-primary">
                                <i class="fa fa-play-circle"></i> Voir la vidéo
                            </span>
                        </a>';
            } else {
                return '<img src="' . $url . '" style="height:60px; width:100px; object-fit:cover; border-radius:4px;" />';
            }
        })->unescape(); */
        $grid->column('lien_video', 'Lien de la vidéo')->display(function ($v) {
            return $v ? "<a href='" . e($v) . "' target='_blank' rel='noopener'><i class='fa fa-play-circle'></i> Ouvrir</a>" : '';
        });
        $grid->column('localisation', __('Localisation'));
        $grid->column('email', __('Email'));
        $grid->column('telephone', __('Telephone'));
        $grid->column('created_at', __('Created at'))->display(function ($createdAt) {
            return \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i');
        });

        $grid->column('updated_at', __('Updated at'))->display(function ($updatedAt) {
            // Exemple pour afficher en français "il y a 2 jours"
            return \Illuminate\Support\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        });
        // $grid->column('created_at', __('Created at'));
        // $grid->column('updated_at', __('Updated at'));
        /* $grid->column('deleted_at', __('Deleted at'));
        $grid->column('created_by', __('Created by'));
        $grid->column('updated_by', __('Updated by'));
        $grid->column('deleted_by', __('Deleted by'));*/
 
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
        $show = new Show(Parametre::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('mot_du_directeur', __('Mot du directeur'));
        $show->file('image_directeur', __('Image directeur'));
        $show->field('qui_somme_nous', __('Qui somme nous'));
        $show->field('histoires', __('Histoires'));
        $show->field('a_propos', __('A propos'));
        $show->field('contacts', __('Contacts'));
        $show->file('image_video', __('Image video'));
        $show->field('lien_video', __('Lien video'));
        $show->field('localisation', __('Localisation'));
        $show->field('email', __('Email'));
        $show->field('telephone', __('Telephone'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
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
        $form = new Form(new Parametre());

        $form->textarea('mot_du_directeur', __('Mot du directeur'));
        $form->image('image_directeur', __('Image directeur'));
        $form->textarea('qui_somme_nous', __('Qui somme nous'));
        $form->textarea('histoires', __('Histoires'));
        $form->textarea('a_propos', __('A propos'));
        $form->text('contacts', __('Contacts'));
        // $form->text('image_video', __('Image video'));
        // ✅ Pour uploader IMAGE ou VIDÉO au choix (champ fichier générique)
        $form->file('image_video', __('Image ou Vidéo'))
            ->uniqueName()
            ->move('parametres/media')
            ->rules('nullable|mimes:jpeg,png,jpg,gif,mp4,avi,mkv|max:51200');
        $form->url('lien_video', 'Lien de la vidéo (Mot de la Directrice)')
            ->rules('nullable|url|max:500')
            ->placeholder('https://www.youtube.com/watch?v=...')
            ->help('Lien YouTube, Vimeo ou fichier .mp4. Il s\'affiche sur la page d\'accueil, dans le bouton « Voir la vidéo de présentation ». Laissez vide pour masquer le bouton.');
        $form->text('localisation', __('Localisation'));
        $form->email('email', __('Email'));
        $form->text('telephone', __('Telephone'));
        // $form->datetime('created_by', __('Created by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('updated_by', __('Updated by'))->default(date('Y-m-d H:i:s'));
        // $form->datetime('deleted_by', __('Deleted by'))->default(date('Y-m-d H:i:s'));

        return $form;
    }
}
