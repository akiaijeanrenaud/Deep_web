<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnneescolairesTable extends Migration
{
    public function up()
    {
        Schema::create('anneescolaires', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->string('abreviation');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('anneescolaires');
    }
}
