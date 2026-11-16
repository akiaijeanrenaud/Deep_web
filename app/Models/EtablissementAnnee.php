<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EtablissementAnnee
 * 
 * @property int $id
 * @property int $etablissement_id
 * @property int $anneescolaire_id
 * @property int $type_rapport_id
 * @property string|null $rapport
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class EtablissementAnnee extends Model
{
	protected $table = 'etablissement_annees';

	protected $casts = [
		'etablissement_id' => 'int',
		'anneescolaire_id' => 'int',
		'type_rapport_id' => 'int'
	];

	protected $fillable = [
		'etablissement_id',
		'anneescolaire_id',
		'type_rapport_id',
		'rapport'
	];
}
