<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ResultatExaman
 * 
 * @property int $id
 * @property string|null $taux
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int $anneescolaires_id
 * @property string|null $diplome
 * 
 * @property Anneescolaire $anneescolaire
 *
 * @package App\Models
 */
class ResultatExaman extends Model
{
	protected $table = 'resultat_examen';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'anneescolaires_id' => 'int'
	];

	protected $fillable = [
		'taux',
		'anneescolaires_id',
		'diplome'
	];

	public function anneescolaire()
	{
		return $this->belongsTo(Anneescolaire::class, 'anneescolaires_id');
	}
}
