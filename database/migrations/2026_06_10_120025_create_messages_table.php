<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('nom_expediteur')->nullable();
            $table->string('email_expediteur')->nullable();
            $table->string('sujet');
            $table->text('contenu')->nullable();
            $table->string('lu')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('created_by')->nullable();
            $table->dateTime('updated_by')->nullable();
            $table->dateTime('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
}
