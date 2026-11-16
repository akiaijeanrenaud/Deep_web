<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixColumnsInDocCommuniqueAutorisationTable extends Migration
{
    public function up()
    {
        Schema::table('doc_communique_autorisation', function (Blueprint $table) {
            $table->string('titre', 255)->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->string('libelle', 255)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('doc_communique_autorisation', function (Blueprint $table) {
            $table->integer('titre')->nullable()->change();
            $table->integer('description')->nullable()->change();
            $table->integer('libelle')->nullable()->change();
        });
    }
}