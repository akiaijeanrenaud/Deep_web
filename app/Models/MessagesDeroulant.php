<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class MessagesDeroulant
 * 
 * @property int $id
 * @property string|null $contenu
 * @property int|null $vitesse
 * @property string|null $couleur_fond
 * @property string|null $couleur_texte
 * @property Carbon|null $date_debut
 * @property Carbon|null $date_fin
 * @property int|null $est_actif
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 *
 * @package App\Models
 */
class MessagesDeroulant extends Model
{
	use SoftDeletes;
	protected $table = 'messages_deroulants';

	protected $casts = [
		'vitesse' => 'int',
		'date_debut' => 'datetime',
		'date_fin' => 'datetime',
		'est_actif' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'contenu',
		'vitesse',
		'couleur_fond',
		'couleur_texte',
		'date_debut',
		'date_fin',
		'est_actif',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
