<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ValeurEngagement
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $icone
 * @property string|null $texte
 * @property int|null $ordre
 * @property bool|null $actif
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class ValeurEngagement extends Model
{
	use SoftDeletes;
	protected $table = 'valeurs_engagement';

	protected $casts = [
		'ordre' => 'int',
		'actif' => 'bool',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'icone',
		'texte',
		'ordre',
		'actif',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
