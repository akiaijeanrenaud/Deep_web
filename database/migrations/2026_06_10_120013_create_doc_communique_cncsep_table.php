<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocCommuniqueCncsepTable extends Migration
{
    public function up()
    {
        Schema::create('doc_communique_cncsep', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->nullable();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('doc_communique_cncsep');
    }
}
