<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Organisation
 * 
 * @property int $id
 * @property string $titre
 * @property string $sous_titre
 * @property string $text_instit
 * @property string $image
 *
 * @package App\Models
 */
class Organisation extends Model
{
	protected $table = 'organisations';
	public $timestamps = false;

	protected $fillable = [
		'titre',
		'sous_titre',
		'text_instit',
		'image'
	];
}
