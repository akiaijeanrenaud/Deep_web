<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DocAnnexeCncsep
 * 
 * @property int $id
 * @property string|null $libelle
 * @property string|null $titre
 * @property string|null $description
 * @property string|null $active
 *
 * @package App\Models
 */
class DocAnnexeCncsep extends Model
{
	protected $table = 'doc_annexe_cncsep';
	public $timestamps = false;

	protected $fillable = [
		'libelle',
		'titre',
		'description',
		'active',
		'created_at',
		'updated_at'
	];
}
