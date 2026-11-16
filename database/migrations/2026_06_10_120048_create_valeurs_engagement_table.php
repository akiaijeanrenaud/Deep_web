<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValeursEngagementTable extends Migration
{
    public function up()
    {
        Schema::create('valeurs_engagement', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->string('icone')->nullable();
            $table->text('texte')->nullable();
            $table->integer('ordre')->nullable();
            $table->boolean('actif')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('valeurs_engagement');
    }
}
