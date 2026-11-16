<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTextesAccueilTable extends Migration
{
    public function up()
    {
        Schema::create('textes_accueil', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 120)->unique();      // ex. hero.titre
            $table->string('section', 60)->nullable();  // ex. hero
            $table->string('libelle', 191)->nullable(); // nom lisible pour l'administrateur
            $table->text('valeur')->nullable();         // le texte affiché sur la page d'accueil
            $table->timestamps();
        });

        // Entrée du menu d'administration, sous « Page d'accueil »
        if (Schema::hasTable('admin_menu')) {
            $parent = DB::table('admin_menu')->where('title', "Page d'accueil")->where('parent_id', 0)->value('id');
            if ($parent && !DB::table('admin_menu')->where('uri', 'textes-accueil')->exists()) {
                DB::table('admin_menu')->insert([
                    'parent_id'  => $parent,
                    'order'      => 17,
                    'title'      => "Textes de la page d'accueil",
                    'icon'       => 'fa-font',
                    'uri'        => 'textes-accueil',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('admin_menu')) {
            DB::table('admin_menu')->where('uri', 'textes-accueil')->delete();
        }
        Schema::dropIfExists('textes_accueil');
    }
}
