<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiplomesTable extends Migration
{
    public function up()
    {
        Schema::create('diplomes', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->nullable();
            $table->string('nombre_annee')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('diplomes');
    }
}
