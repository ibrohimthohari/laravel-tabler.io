<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Menu;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminLevel = Level::where('level_code', 'superadmin')->first();

        $role = Role::create([
            'name' => 'Super Admin',
            'level_id' => $superAdminLevel->id,
            'guard_name' => 'web',
            'active' => true,
        ]);

        $masterChildren = [
            'Users', 'Roles', 'Menu', 'Organizations', 'Levels', 'Settings', 'Log Activity',
        ];

        $menuIds = Menu::whereIn('name', $masterChildren)
            ->orWhere('name', 'Dashboard')
            ->orWhere('name', 'Master')
            ->pluck('id')
            ->toArray();

        $role->menus()->sync($menuIds);
    }
}
