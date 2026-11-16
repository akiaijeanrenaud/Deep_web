<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Domaine
 * 
 * @property int $id
 * @property string|null $titre_demande_agrement
 * @property string|null $sous_titre_demande_agrement
 * @property string|null $contenu_demande_agrement
 * @property string|null $icon_demande_agrement
 * @property string|null $icon_maj_contact_etab
 * @property string|null $titre_maj_contact_etab
 * @property string|null $sous_titre_maj_contact_etab
 * @property string|null $contenu_maj_contact_etab
 * @property string|null $icon_autorisation_exercer
 * @property string|null $titre_autorisation_exercer
 * @property string|null $sous_titre_autorisation_exercer
 * @property string|null $contenu_autorisation_exercer
 * @property string|null $icon_transfert_report
 * @property string|null $titre_transfert_report
 * @property string|null $sous_titre_transfert_report
 * @property string|null $contenu_transfert_report
 * @property string|null $icon_recueil_capacite
 * @property string|null $titre_recueil_capacite
 * @property string|null $sous_titre_recueil_capacite
 * @property string|null $contenu_recueil_capacite
 * @property string|null $icon_edition_decision
 * @property string|null $titre_edition_decision
 * @property string|null $sous_titre_edition_decision
 * @property string|null $contenu_edition_decision
 *
 * @package App\Models
 */
class Domaine extends Model
{
	protected $table = 'domaine';
	public $timestamps = false;

	protected $fillable = [
		'titre_demande_agrement',
		'sous_titre_demande_agrement',
		'contenu_demande_agrement',
		'icon_demande_agrement',
		'icon_maj_contact_etab',
		'titre_maj_contact_etab',
		'sous_titre_maj_contact_etab',
		'contenu_maj_contact_etab',
		'icon_autorisation_exercer',
		'titre_autorisation_exercer',
		'sous_titre_autorisation_exercer',
		'contenu_autorisation_exercer',
		'icon_transfert_report',
		'titre_transfert_report',
		'sous_titre_transfert_report',
		'contenu_transfert_report',
		'icon_recueil_capacite',
		'titre_recueil_capacite',
		'sous_titre_recueil_capacite',
		'contenu_recueil_capacite',
		'icon_edition_decision',
		'titre_edition_decision',
		'sous_titre_edition_decision',
		'contenu_edition_decision'
	];
}
