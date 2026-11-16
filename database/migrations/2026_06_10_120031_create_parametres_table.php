<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParametresTable extends Migration
{
    public function up()
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->text('mot_du_directeur')->nullable();
            $table->string('image_directeur')->nullable();
            $table->text('qui_somme_nous')->nullable();
            $table->text('histoires')->nullable();
            $table->text('a_propos')->nullable();
            $table->string('contacts')->nullable();
            $table->string('image_video')->nullable();
            $table->string('lien_video')->nullable();
            $table->string('localisation')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('parametres');
    }
}
