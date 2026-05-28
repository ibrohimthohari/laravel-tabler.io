<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Language;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $en = Language::firstOrCreate(['code' => 'en', 'name' => 'English', 'active' => true]);
        $id = Language::firstOrCreate(['code' => 'id', 'name' => 'Bahasa Indonesia', 'active' => true]);

        $attachLang = function ($menu, $enLabel, $idLabel) use ($en, $id) {
            $menu->languages()->attach([
                $en->id => ['mark' => $enLabel],
                $id->id => ['mark' => $idLabel],
            ]);
        };

        // Format: [name, code, route, icon, children]
        $structure = [
            ['Dashboard', 'dashboard', '/', 'dashboard', []],
            ['Master', 'master', '#', 'database', [
                ['User Management', 'master-user', '#', 'users', [
                    ['Users', 'master-users', '/master/users', 'user', []],
                    ['Roles', 'master-roles', '/master/roles', 'shield', []],
                    ['Menu', 'master-menu', '/master/menu', 'list', []],
                ]],
                ['Organisasi', 'master-org', '#', 'building', [
                    ['Level Organisasi', 'master-levels', '/master/levels', 'layers', []],
                    ['Struktur Organisasi', 'master-organization', '/master/organization', 'sitemap', []],
                    ['Jabatan', 'master-positions', '/master/positions', 'briefcase', []],
                ]],
            ]],
            ['Settings', 'settings', '/settings', 'settings', []],
        ];

        $sort = 1;
        foreach ($structure as $l1) {
            $menu1 = Menu::create([
                'parent_id' => null,
                'name' => $l1[0],
                'code' => $l1[1],
                'route' => $l1[2],
                'icon' => $l1[3],
                'placement' => 'both',
                'menu_level' => 1,
                'sort' => $sort++,
                'tree_view' => null,
                'active' => true,
                'visible' => true,
            ]);
            $menu1->update(['tree_view' => (string)$menu1->id]);
            $attachLang($menu1, $l1[0], $l1[0]);

            $sort2 = 1;
            foreach ($l1[4] as $l2) {
                $menu2 = Menu::create([
                    'parent_id' => $menu1->id,
                    'name' => $l2[0],
                    'code' => $l2[1],
                    'route' => $l2[2],
                    'icon' => $l2[3],
                    'placement' => 'both',
                    'menu_level' => 2,
                    'sort' => $sort2++,
                    'tree_view' => null,
                    'active' => true,
                    'visible' => true,
                ]);
                $menu2->update(['tree_view' => "{$menu1->id},{$menu2->id}"]);
                $attachLang($menu2, $l2[0], $l2[0]);

                $sort3 = 1;
                foreach ($l2[4] as $l3) {
                    $menu3 = Menu::create([
                        'parent_id' => $menu2->id,
                        'name' => $l3[0],
                        'code' => $l3[1],
                        'route' => $l3[2],
                        'icon' => $l3[3],
                        'placement' => 'both',
                        'menu_level' => 3,
                        'sort' => $sort3++,
                        'tree_view' => null,
                        'active' => true,
                        'visible' => true,
                    ]);
                    $menu3->update(['tree_view' => "{$menu1->id},{$menu2->id},{$menu3->id}"]);
                    $attachLang($menu3, $l3[0], $l3[0]);
                }
            }
        }
    }
}
