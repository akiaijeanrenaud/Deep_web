<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocAnnexeCncsepTable extends Migration
{
    public function up()
    {
        Schema::create('doc_annexe_cncsep', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->nullable();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->string('active')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('doc_annexe_cncsep');
    }
}
