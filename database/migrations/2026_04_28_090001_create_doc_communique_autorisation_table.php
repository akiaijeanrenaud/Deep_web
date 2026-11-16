<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocCommuniqueAutorisationTable extends Migration
{
    public function up()
    {
        Schema::create('doc_communique_autorisation', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('libelle')->nullable();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(false);
        });
    }

    public function down()
    {
        Schema::dropIfExists('doc_communique_autorisation');
    }
}
