<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Texte
 * 
 * @property int $id
 * @property string|null $libelle
 * @property string|null $texte
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property int $type_textes_id
 * 
 * @property TypeTexte $type_texte
 *
 * @package App\Models
 */
class Texte extends Model
{
	use SoftDeletes;
	protected $table = 'textes';

	protected $casts = [
		'created_by' => 'int',
		'updated_by' => 'int',
		'deleted_by' => 'int',
		'type_textes_id' => 'int'
	];

	protected $fillable = [
		'libelle',
		'texte',
		'created_by',
		'updated_by',
		'deleted_by',
		'type_textes_id'
	];

	public function type_texte()
	{
		return $this->belongsTo(TypeTexte::class, 'type_textes_id');
	}
}
