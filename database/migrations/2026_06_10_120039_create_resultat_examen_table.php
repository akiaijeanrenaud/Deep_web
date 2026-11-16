<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatExamenTable extends Migration
{
    public function up()
    {
        Schema::create('resultat_examen', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('taux')->nullable();
            $table->unsignedBigInteger('anneescolaires_id')->nullable();
            $table->string('diplome')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resultat_examen');
    }
}
