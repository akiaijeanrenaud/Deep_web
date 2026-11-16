<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTextesTable extends Migration
{
    public function up()
    {
        Schema::create('textes', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->nullable();
            $table->text('texte')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->unsignedBigInteger('type_textes_id')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('textes');
    }
}
