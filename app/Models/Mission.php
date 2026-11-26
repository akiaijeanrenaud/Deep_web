<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Mission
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
 *
 * @package App\Models
 */
class Mission extends Model
{
	use SoftDeletes;
	protected $table = 'missions';

	protected $casts = [
		'created_by' => 'datetime',
		'updated_by' => 'datetime',
		'deleted_by' => 'datetime'
	];

	protected $fillable = [
		'titre',
		'description',
		'image',
		'article',
		'created_by',
		'updated_by',
		'deleted_by'
	];

	/** La colonne « article » n'accepte pas NULL : un article vide est enregistré comme texte vide. */
	public function setArticleAttribute($valeur)
	{
		$this->attributes['article'] = $valeur ?? '';
	}
}
