<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToMissionsTable extends Migration
{
    public function up()
    {
        // La colonne était utilisée par le modèle, l'administration et la page « Nos missions »
        // mais n'existait pas dans la table.
        if (!Schema::hasColumn('missions', 'image')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->string('image')->nullable()->after('titre');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('missions', 'image')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
}
