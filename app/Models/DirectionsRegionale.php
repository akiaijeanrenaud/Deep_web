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
 * Class DirectionsRegionale
 * 
 * @property int $id
 * @property string|null $chef_lieu
 * @property string|null $libelle
 * @property string|null $ressort_territorial
 * @property string|null $nom_et_prenom
 * @property string|null $contact
 * @property string|null $email
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * 
 * @property Collection|Etablissement[] $etablissements
 *
 * @package App\Models
 */
class DirectionsRegionale extends Model
{
	use SoftDeletes;
	protected $table = 'directions_regionales';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'chef_lieu',
		'libelle',
		'ressort_territorial',
		'nom_et_prenom',
		'contact',
		'email',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function etablissements()
	{
		return $this->hasMany(Etablissement::class, 'directions_regionales_id');
	}
}
