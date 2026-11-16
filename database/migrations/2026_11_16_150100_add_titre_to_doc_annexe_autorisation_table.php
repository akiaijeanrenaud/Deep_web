<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTitreToDocAnnexeAutorisationTable extends Migration
{
    public function up()
    {
        // Le formulaire d'administration et le modèle utilisent « titre » (déjà présent dans doc_annexe_cncsep).
        if (!Schema::hasColumn('doc_annexe_autorisation', 'titre')) {
            Schema::table('doc_annexe_autorisation', function (Blueprint $table) {
                $table->string('titre')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('doc_annexe_autorisation', 'titre')) {
            Schema::table('doc_annexe_autorisation', function (Blueprint $table) {
                $table->dropColumn('titre');
            });
        }
    }
}
