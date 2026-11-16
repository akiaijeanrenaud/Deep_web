<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Actualite
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $contenu
 * @property array|null $galerie
 * @property string|null $image_url
 * @property Carbon|null $date_publication
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Actualite extends Model
{
	use SoftDeletes;
	protected $table = 'actualites';

	protected $casts = [
		'galerie' => 'json',
		'date_publication' => 'datetime',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'contenu',
		'galerie',
		'image_url',
		'date_publication',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
