<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendezVousTable extends Migration
{
    public function up()
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('numero')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('heure')->nullable();
            $table->string('motif')->nullable();
            $table->string('fontion_etablissement')->nullable();
            $table->string('statut')->nullable();
            $table->string('email');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rendez_vous');
    }
}
