<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultatsTable extends Migration
{
    public function up()
    {
        Schema::create('resultats', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
            $table->unsignedBigInteger('concours_id')->nullable();
            $table->unsignedBigInteger('orientations_id')->nullable();
            $table->unsignedBigInteger('transferts_id')->nullable();
            $table->unsignedBigInteger('passerelles_id')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resultats');
    }
}
