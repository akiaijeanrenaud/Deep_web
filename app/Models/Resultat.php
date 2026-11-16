<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Resultat
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 * @property int $concours_id
 * @property int $orientations_id
 * @property int $transferts_id
 * @property int $passerelles_id
 * 
 * @property Concour $concour
 * @property Orientation $orientation
 * @property Passerelle $passerelle
 * @property Transfert $transfert
 *
 * @package App\Models
 */
class Resultat extends Model
{
	use SoftDeletes;
	protected $table = 'resultats';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime',
		'concours_id' => 'int',
		'orientations_id' => 'int',
		'transferts_id' => 'int',
		'passerelles_id' => 'int'
	];

	protected $fillable = [
		'titre',
		'description',
		'created_by',
		'updated_by',
		'deleted_by',
		'concours_id',
		'orientations_id',
		'transferts_id',
		'passerelles_id'
	];

	public function concour()
	{
		return $this->belongsTo(Concour::class, 'concours_id');
	}

	public function orientation()
	{
		return $this->belongsTo(Orientation::class, 'orientations_id');
	}

	public function passerelle()
	{
		return $this->belongsTo(Passerelle::class, 'passerelles_id');
	}

	public function transfert()
	{
		return $this->belongsTo(Transfert::class, 'transferts_id');
	}
}
