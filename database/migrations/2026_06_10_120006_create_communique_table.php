<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommuniqueTable extends Migration
{
    public function up()
    {
        Schema::create('communique', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('titre')->nullable();
            $table->string('fichier')->nullable();
            $table->string('categorie')->nullable();
            $table->dateTime('date_publication')->nullable();
            $table->integer('flash_info')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('communique');
    }
}
