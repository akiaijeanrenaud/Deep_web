<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DocCommuniqueCncsep
 * 
 * @property int $id
 * @property string|null $libelle
 * @property string|null $titre
 * @property string|null $description
 * @property bool $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class DocCommuniqueCncsep extends Model
{
	protected $table = 'doc_communique_cncsep';

	protected $casts = [
		'active' => 'bool'
	];

	protected $fillable = [
		'libelle',
		'titre',
		'description',
		'active'
	];
}
