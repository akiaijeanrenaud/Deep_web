<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CarrouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Carrousel::create([
            'titre' => 'Bienvenue sur la plateforme DEEP',
            'description' => 'Découvrez tous nos services et documents pour l\'enseignement privé en Côte d\'Ivoire',
            'image_url' => 'carousel1.jpg',
            'active' => true
        ]);

        \App\Models\Carrousel::create([
            'titre' => 'CNCSEP - Excellence Éducative',
            'description' => 'Le Comité National de Coordination du Suivi des Établissements Privés',
            'image_url' => 'carousel2.jpg',
            'active' => true
        ]);

        \App\Models\Carrousel::create([
            'titre' => 'Documents Administratifs',
            'description' => 'Accédez à tous les formulaires et documents nécessaires',
            'image_url' => 'carousel3.jpg',
            'active' => true
        ]);
    }
}
