<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Mediatheque
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $categorie
 * @property string|null $media_url
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Mediatheque extends Model
{
	use SoftDeletes;
	protected $table = 'mediatheques';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'categorie',
		'media_url',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
