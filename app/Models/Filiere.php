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
 * Class Filiere
 * 
 * @property int $id
 * @property string|null $code
 * @property string|null $libelle
 * @property string|null $description
 * @property string|null $icone_url
 * @property string|null $video_url
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * @property int $diplomes_id
 * 
 * @property Diplome $diplome
 * @property Collection|Etablissement[] $etablissements
 *
 * @package App\Models
 */
class Filiere extends Model
{
	use SoftDeletes;
	protected $table = 'filieres';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime',
		'diplomes_id' => 'int'
	];

	protected $fillable = [
		'code',
		'libelle',
		'description',
		'icone_url',
		'video_url',
		'created_by',
		'updated_by',
		'deleted_by',
		'diplomes_id'
	];

	public function diplome()
	{
		return $this->belongsTo(Diplome::class, 'diplomes_id');
	}

	public function etablissements()
	{
		return $this->belongsToMany(Etablissement::class, 'etablissements_filieres', 'filieres_id', 'etablissements_id')
					->withPivot('id_etabfilieres', 'deleted_at', 'created_by', 'updated_by', 'deleted_by')
					->withTimestamps();
	}
}
