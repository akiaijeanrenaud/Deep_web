<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarousselsTable extends Migration
{
    public function up()
    {
        Schema::create('caroussels', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->string('lien_action')->nullable();
            $table->boolean('active')->default(true);
            $table->string('ordre')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('caroussels');
    }
}
