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
 * Class Etablissement
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $nom
 * @property string|null $contact
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * @property int $directions_regionales_id
 * 
 * @property DirectionsRegionale $directions_regionale
 * @property Collection|Filiere[] $filieres
 *
 * @package App\Models
 */
class Etablissement extends Model
{
	use SoftDeletes;
	protected $table = 'etablissements';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime',
		'directions_regionales_id' => 'int'
	];

	protected $fillable = [
		'code',
		'nom',
		'contact',
		'created_by',
		'updated_by',
		'deleted_by',
		'directions_regionales_id'
	];

	public function directions_regionale()
	{
		return $this->belongsTo(DirectionsRegionale::class, 'directions_regionales_id');
	}

	public function filieres()
	{
		return $this->belongsToMany(Filiere::class, 'etablissements_filieres', 'etablissements_id', 'filieres_id')
					->withPivot('id_etabfilieres', 'deleted_at', 'created_by', 'updated_by', 'deleted_by')
					->withTimestamps();
	}
}
