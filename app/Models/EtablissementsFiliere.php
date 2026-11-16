<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class EtablissementsFiliere
 * 
 * @property int $id_etabfilieres
 * @property int $etablissements_id
 * @property int $filieres_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * 
 * @property Etablissement $etablissement
 * @property Filiere $filiere
 *
 * @package App\Models
 */
class EtablissementsFiliere extends Model
{
	use SoftDeletes;
	protected $table = 'etablissements_filieres';
	protected $primaryKey = 'id_etabfilieres';

	protected $casts = [
		'etablissements_id' => 'int',
		'filieres_id' => 'int',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'etablissements_id',
		'filieres_id',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	public function etablissement()
	{
		return $this->belongsTo(Etablissement::class, 'etablissements_id');
	}

	public function filiere()
	{
		return $this->belongsTo(Filiere::class, 'filieres_id');
	}
}
