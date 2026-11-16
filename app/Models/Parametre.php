<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Parametre
 * 
 * @property int $id
 * @property string|null $mot_du_directeur
 * @property string|null $image_directeur
 * @property string|null $qui_somme_nous
 * @property string|null $histoires
 * @property string|null $a_propos
 * @property string|null $contacts
 * @property string|null $image_video
 * @property string|null $lien_video
 * @property string|null $localisation
 * @property string|null $email
 * @property string|null $telephone
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Parametre extends Model
{
	use SoftDeletes;
	protected $table = 'parametres';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'mot_du_directeur',
		'image_directeur',
		'qui_somme_nous',
		'histoires',
		'a_propos',
		'contacts',
		'image_video',
		'lien_video',
		'localisation',
		'email',
		'telephone',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
