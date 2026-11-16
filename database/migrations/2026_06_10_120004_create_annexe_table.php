<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnexeTable extends Migration
{
    public function up()
    {
        Schema::create('annexe', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('titre')->nullable();
            $table->string('lien')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('annexe');
    }
}
