<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReseauxSociauxTable extends Migration
{
    public function up()
    {
        Schema::create('reseaux_sociaux', function (Blueprint $table) {
            $table->id();
            $table->string('plateforme')->nullable();
            $table->string('icone_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
            $table->string('lien')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reseaux_sociaux');
    }
}
