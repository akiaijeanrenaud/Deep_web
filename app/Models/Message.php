<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Message
 * 
 * @property int $id
 * @property string|null $nom_expediteur
 * @property string|null $email_expediteur
 * @property string $sujet
 * @property string|null $contenu
 * @property string|null $lu
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $created_by
 * @property Carbon|null $updated_by
 * @property Carbon|null $deleted_by
 *
 * @package App\Models
 */
class Message extends Model
{
	use SoftDeletes;
	protected $table = 'messages';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'nom_expediteur',
		'email_expediteur',
		'sujet',
		'contenu',
		'lu',
		'created_by',
		'updated_by',
		'deleted_by'
	];
}
