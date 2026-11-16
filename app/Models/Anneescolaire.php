<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Anneescolaire
 * 
 * @property int $id
 * @property string $libelle
 * @property string $abreviation
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ResultatExaman[] $resultat_examen
 *
 * @package App\Models
 */
class Anneescolaire extends Model
{
	protected $table = 'anneescolaires';

	protected $fillable = [
		'libelle',
		'abreviation'
	];

	public function resultat_examen()
	{
		return $this->hasMany(ResultatExaman::class, 'anneescolaires_id');
	}
}
