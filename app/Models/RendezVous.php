<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class RendezVou
 * 
 * @property int $id
 * @property string|null $nom
 * @property string|null $prenom
 * @property string|null $numero
 * @property Carbon|null $date
 * @property Carbon|null $heure
 * @property string|null $motif
 * @property string|null $fontion_etablissement
 * @property string|null $statut
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string $email
 *
 * @package App\Models
 */
class RendezVous extends Model
{
	use SoftDeletes;
	protected $table = 'rendez_vous';
	public $incrementing = true;
	// public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'date' => 'datetime',
		'heure' => 'datetime'
	];

	protected $fillable = [
		'nom',
		'prenom',
		'numero',
		'date',
		'heure',
		'motif',
		'fontion_etablissement',
		'statut',
		'email'
	];



	public function up()
	{
		Schema::table('rendez_vous', function (Blueprint $table) {
			$table->id()->change(); // remet id en AUTO_INCREMENT
		});
	}
}
