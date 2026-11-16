<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class LiensExterne
 * 
 * @property int $id_lien_externe
 * @property string|null $libelle
 * @property string|null $url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $crated_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class LiensExterne extends Model
{
	use SoftDeletes;
	protected $table = 'liens_externes';
	protected $primaryKey = 'id_lien_externe';

	protected $casts = [
		'crated_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'libelle',
		'url',
		'crated_by',
		'updated_by',
		'deleted_by'
	];
}
