<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Communique
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $fichier
 * @property string|null $categorie
 * @property Carbon|null $date_publication
 * @property int|null $flash_info
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 *
 * @package App\Models
 */
class Communique extends Model
{
	use SoftDeletes;
	protected $table = 'communique';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'date_publication' => 'datetime',
		'flash_info' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'titre',
		'fichier',
		'categorie',
		'date_publication',
		'flash_info',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
