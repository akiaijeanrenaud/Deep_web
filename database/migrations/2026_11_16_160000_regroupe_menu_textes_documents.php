<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RegroupeMenuTextesDocuments extends Migration
{
    /** uri => [groupe, nouveau titre, ancien titre] */
    private const ENTREES = [
        'doc-annexe-cncseps'             => ['CNCSEP', 'Annexes',      'CNCSEP - Annexes'],
        'doc-communique-cncseps'         => ['CNCSEP', 'Communiqués',  'CNCSEP - Communiqués'],
        'doc-annexe-autorisations'       => ['Autorisations d\'exercer', 'Annexes',     'Autorisations - Annexes'],
        'doc-communique-autorisations'   => ['Autorisations d\'exercer', 'Communiqués', 'Autorisations - Communiqués'],
    ];

    private const GROUPES = [
        'CNCSEP'                 => ['fa-gavel', 40],
        'Autorisations d\'exercer' => ['fa-id-card-o', 44],
    ];

    public function up()
    {
        if (!Schema::hasTable('admin_menu')) { return; }
        $parent = DB::table('admin_menu')->where('title', 'Textes & Documents')->where('parent_id', 0)->value('id');
        if (!$parent) { return; }

        $ids = [];
        foreach (self::GROUPES as $titre => [$icone, $ordre]) {
            $id = DB::table('admin_menu')->where('parent_id', $parent)->where('title', $titre)->where('uri', '')->value('id');
            if (!$id) {
                $id = DB::table('admin_menu')->insertGetId([
                    'parent_id' => $parent, 'order' => $ordre, 'title' => $titre,
                    'icon' => $icone, 'uri' => '', 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            $ids[$titre] = $id;
        }

        foreach (self::ENTREES as $uri => [$groupe, $titre]) {
            DB::table('admin_menu')->where('uri', $uri)->update([
                'parent_id' => $ids[$groupe], 'title' => $titre, 'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        if (!Schema::hasTable('admin_menu')) { return; }
        $parent = DB::table('admin_menu')->where('title', 'Textes & Documents')->where('parent_id', 0)->value('id');
        if (!$parent) { return; }
        foreach (self::ENTREES as $uri => [$groupe, $nouveau, $ancien]) {
            DB::table('admin_menu')->where('uri', $uri)->update(['parent_id' => $parent, 'title' => $ancien, 'updated_at' => now()]);
        }
        foreach (array_keys(self::GROUPES) as $titre) {
            DB::table('admin_menu')->where('parent_id', $parent)->where('title', $titre)->where('uri', '')->delete();
        }
    }
}
