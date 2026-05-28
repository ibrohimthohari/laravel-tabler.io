<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminLevel = Level::where('level_code', 'superadmin')->first();
        $superAdminRole = Role::where('name', 'Super Admin')->first();

        $user = User::create([
            'uuid' => (string) Str::uuid(),
            'level_id' => $superAdminLevel->id,
            'role_id' => $superAdminRole->id,
            'username' => 'admin',
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('Admin123!'),
            'is_active' => true,
        ]);

        $masterChildren = [
            'Users', 'Roles', 'Menu', 'Organizations', 'Levels', 'Settings', 'Log Activity',
        ];

        $menuIds = Menu::whereIn('name', $masterChildren)
            ->orWhere('name', 'Dashboard')
            ->orWhere('name', 'Master')
            ->pluck('id')
            ->toArray();

        $user->menus()->sync($menuIds);
    }
}
