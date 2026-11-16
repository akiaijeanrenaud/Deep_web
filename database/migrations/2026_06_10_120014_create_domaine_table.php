<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDomaineTable extends Migration
{
    public function up()
    {
        Schema::create('domaine', function (Blueprint $table) {
            $table->id();
            $table->string('titre_demande_agrement')->nullable();
            $table->string('sous_titre_demande_agrement')->nullable();
            $table->text('contenu_demande_agrement')->nullable();
            $table->string('icon_demande_agrement')->nullable();
            $table->string('icon_maj_contact_etab')->nullable();
            $table->string('titre_maj_contact_etab')->nullable();
            $table->string('sous_titre_maj_contact_etab')->nullable();
            $table->text('contenu_maj_contact_etab')->nullable();
            $table->string('icon_autorisation_exercer')->nullable();
            $table->string('titre_autorisation_exercer')->nullable();
            $table->string('sous_titre_autorisation_exercer')->nullable();
            $table->text('contenu_autorisation_exercer')->nullable();
            $table->string('icon_transfert_report')->nullable();
            $table->string('titre_transfert_report')->nullable();
            $table->string('sous_titre_transfert_report')->nullable();
            $table->text('contenu_transfert_report')->nullable();
            $table->string('icon_recueil_capacite')->nullable();
            $table->string('titre_recueil_capacite')->nullable();
            $table->string('sous_titre_recueil_capacite')->nullable();
            $table->text('contenu_recueil_capacite')->nullable();
            $table->string('icon_edition_decision')->nullable();
            $table->string('titre_edition_decision')->nullable();
            $table->string('sous_titre_edition_decision')->nullable();
            $table->text('contenu_edition_decision')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('domaine');
    }
}
