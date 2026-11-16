<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesDeroulantsTable extends Migration
{
    public function up()
    {
        Schema::create('messages_deroulants', function (Blueprint $table) {
            $table->id();
            $table->text('contenu')->nullable();
            $table->integer('vitesse')->nullable();
            $table->string('couleur_fond')->nullable();
            $table->string('couleur_texte')->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->integer('est_actif')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages_deroulants');
    }
}
