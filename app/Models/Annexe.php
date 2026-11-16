<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Annexe
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $lien
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 *
 * @package App\Models
 */
class Annexe extends Model
{
	use SoftDeletes;
	protected $table = 'annexe';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int'
	];

	protected $fillable = [
		'titre',
		'lien',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
