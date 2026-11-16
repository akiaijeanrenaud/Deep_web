<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDirectionsRegionalesTable extends Migration
{
    public function up()
    {
        Schema::create('directions_regionales', function (Blueprint $table) {
            $table->id();
            $table->string('chef_lieu')->nullable();
            $table->string('libelle')->nullable();
            $table->string('ressort_territorial')->nullable();
            $table->string('nom_et_prenom')->nullable();
            $table->string('contact')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('directions_regionales');
    }
}
