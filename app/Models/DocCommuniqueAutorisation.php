<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DocCommuniqueAutorisation
 * 
 * @property int $id
 * @property string $libelle
 * @property string $description
 * @property bool $active
 *
 * @package App\Models
 */
class DocCommuniqueAutorisation extends Model
{
	protected $table = 'doc_communique_autorisation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'libelle' => 'string',
		'description' => 'string',
		'active' => 'boolean'
	];

	protected $fillable = [
		'id',
		'libelle',
		'titre',
		'description',
		'active'
	];
}
