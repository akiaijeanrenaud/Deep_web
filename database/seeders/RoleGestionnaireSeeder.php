<?php

namespace Database\Seeders;

use Encore\Admin\Auth\Database\Permission;
use Encore\Admin\Auth\Database\Role;
use Illuminate\Database\Seeder;

/**
 * Rôle « Gestionnaire » : accès à tout l'administration SAUF
 *   /auth/roles, /auth/permissions, /auth/menu, /auth/logs.
 *
 * Laravel-Admin n'a pas de règle « tout sauf » : le rôle est donc lié à une seule permission
 * qui liste les écrans autorisés (tous ceux du menu, les utilisateurs, le profil, la connexion
 * et les actions internes). Relancer le script met la liste à jour sans créer de doublon.
 */
class RoleGestionnaireSeeder extends Seeder
{
    private const ECRANS = [
        'activites', 'actualites', 'caroussels', 'carrousels', 'statistiques', 'missions', 'organisations',
        'domaines', 'parametres', 'textes-accueil',
        'etablissements', 'directions-regionales', 'filieres', 'diplomes', 'anneescolaires',
        'etablissement-annees', 'etablissements-filieres',
        'examens', 'resultats', 'resultat-examen', 'concours', 'orientations', 'passerelles', 'transferts', 'type-rapports',
        'textes', 'type-textes', 'annexes', 'decisions',
        'doc-annexe-cncseps', 'doc-communique-cncseps', 'doc-annexe-autorisations', 'doc-communique-autorisations',
        'communiques', 'messages', 'messages-deroulants', 'newsletters', 'popups', 'reseaux-sociauxes',
        'mediatheques', 'faqs', 'liens-externes',
        'equipes', 'fonctions', 'utilisateurs',
        'demandes', 'type-demandes', 'rendez-vous', 'reaffectations',
        'partenaires', 'souscripteurs',
    ];

    public function run()
    {
        $chemins = ['/'];                                       // tableau de bord
        foreach (self::ECRANS as $e) {
            $chemins[] = '/' . $e;
            $chemins[] = '/' . $e . '/*';
        }
        $chemins = array_merge($chemins, [
            '/import-liste/*',                                  // importation de listes (établissements, directions régionales)
            '/auth/users', '/auth/users/*',                     // comptes administrateurs
            '/auth/setting',                                    // profil de l'utilisateur
            '/auth/login', '/auth/logout',
            '/_handle_form_', '/_handle_action_', '/_handle_selectable_', '/_handle_renderable_',   // actions internes (formulaires, boutons, sélecteurs)
        ]);

        $permission = Permission::where('slug', 'acces.plateforme')->first() ?: new Permission();
        $permission->fill([
            'name'        => 'Accès plateforme hors administration',
            'slug'        => 'acces.plateforme',
            'http_method' => [],
            'http_path'   => implode("\n", $chemins),
        ])->save();

        $role = Role::where('slug', 'gestionnaire')->first() ?: new Role();
        $role->fill(['name' => 'Gestionnaire', 'slug' => 'gestionnaire'])->save();
        $role->permissions()->syncWithoutDetaching([$permission->id]);

        $this->command?->info('Rôle « Gestionnaire » prêt, lié à la permission « ' . $permission->name . ' ».');
    }
}
