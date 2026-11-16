<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediathequesTable extends Migration
{
    public function up()
    {
        Schema::create('mediatheques', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->string('categorie')->nullable();
            $table->string('media_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mediatheques');
    }
}
