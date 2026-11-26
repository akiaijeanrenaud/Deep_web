<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArticleToMissionsTable extends Migration
{
    public function up()
    {
        // Colonne déjà ajoutée à la main sur la base actuelle : on ne la recrée pas.
        if (!Schema::hasColumn('missions', 'article')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->longText('article')->nullable()->after('description');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('missions', 'article')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->dropColumn('article');
            });
        }
    }
}