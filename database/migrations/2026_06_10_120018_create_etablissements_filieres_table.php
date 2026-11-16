<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtablissementsFilieresTable extends Migration
{
    public function up()
    {
        Schema::create('etablissements_filieres', function (Blueprint $table) {
            $table->id('id_etabfilieres');
            $table->unsignedBigInteger('etablissements_id')->nullable();
            $table->unsignedBigInteger('filieres_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('etablissements_filieres');
    }
}
