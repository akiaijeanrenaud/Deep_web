<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Examen
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $image
 * @property string|null $lien
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Examen extends Model
{
	use SoftDeletes;
	protected $table = 'examens';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'image',
		'lien',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
