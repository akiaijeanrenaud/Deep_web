<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DocAnnexeAutorisation
 * 
 * @property int $id
 * @property string|null $libelle
 * @property string|null $description
 * @property bool $active
 *
 * @package App\Models
 */
class DocAnnexeAutorisation extends Model
{
	protected $table = 'doc_annexe_autorisation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'id',
		'libelle',
		'titre',
		'description',
		'active'
	];
}
