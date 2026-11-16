<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Popup
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $message
 * @property string|null $image
 * @property string|null $boutton_texte
 * @property string|null $button_lien
 * @property Carbon|null $date_debut
 * @property Carbon|null $date_fin
 * @property bool|null $est_actif
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 *
 * @package App\Models
 */
class Popup extends Model
{
	use SoftDeletes;
	protected $table = 'popups';

	protected $casts = [
		'date_debut' => 'datetime',
		'date_fin' => 'datetime',
		'est_actif' => 'bool',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'titre',
		'message',
		'image',
		'boutton_texte',
		'button_lien',
		'date_debut',
		'date_fin',
		'est_actif',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
