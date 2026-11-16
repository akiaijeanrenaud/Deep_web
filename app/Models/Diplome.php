<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Diplome
 * 
 * @property int $id
 * @property string|null $libelle
 * @property string|null $nombre_annee
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * 
 * @property Collection|Filiere[] $filieres
 *
 * @package App\Models
 */
class Diplome extends Model
{
	use SoftDeletes;
	protected $table = 'diplomes';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'libelle',
		'nombre_annee',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function filieres()
	{
		return $this->hasMany(Filiere::class, 'diplomes_id');
	}
}
