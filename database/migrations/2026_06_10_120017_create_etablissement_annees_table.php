<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtablissementAnneesTable extends Migration
{
    public function up()
    {
        Schema::create('etablissement_annees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etablissement_id')->nullable();
            $table->unsignedBigInteger('anneescolaire_id')->nullable();
            $table->unsignedBigInteger('type_rapport_id')->nullable();
            $table->string('rapport')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('etablissement_annees');
    }
}
