<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Decision
 * 
 * @property int $id
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $document_url
 * @property Carbon|null $date_decision
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Decision extends Model
{
	use SoftDeletes;
	protected $table = 'decisions';

	protected $casts = [
		'date_decision' => 'datetime',
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'document_url',
		'date_decision',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
