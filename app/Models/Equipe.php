<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Equipe
 * 
 * @property int $id
 * @property string|null $nom
 * @property string|null $image_url
 * @property int $fonctions_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * 
 * @property Fonction $fonction
 *
 * @package App\Models
 */
class Equipe extends Model
{
	use SoftDeletes;
	protected $table = 'equipes';

	protected $casts = [
		'fonctions_id' => 'int',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'nom',
		'image_url',
		'fonctions_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function fonction()
	{
		return $this->belongsTo(Fonction::class, 'fonctions_id');
	}
}
