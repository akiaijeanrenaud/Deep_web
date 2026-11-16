<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiensExternesTable extends Migration
{
    public function up()
    {
        Schema::create('liens_externes', function (Blueprint $table) {
            $table->id('id_lien_externe');
            $table->string('libelle')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('crated_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('liens_externes');
    }
}
