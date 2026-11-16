<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Activite
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $image_url
 * @property Carbon|null $date_activite
 * @property array|null $galerie
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Activite extends Model
{
	use SoftDeletes;
	protected $table = 'activites';

	protected $casts = [
		'date_activite' => 'datetime',
		'galerie' => 'json',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'image_url',
		'date_activite',
		'galerie',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
