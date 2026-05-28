<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        Level::create([
            'name' => 'Super Admin',
            'code' => 'SA',
            'level_code' => 'superadmin',
            'description' => 'Super Administrator dengan akses penuh',
            'active' => true,
        ]);

        Level::create([
            'name' => 'Admin',
            'code' => 'A',
            'level_code' => 'admin',
            'description' => 'Administrator dengan akses terbatas',
            'active' => true,
        ]);

        Level::create([
            'name' => 'Operator',
            'code' => 'O',
            'level_code' => 'operator',
            'description' => 'Operator dengan akses operasional',
            'active' => true,
        ]);
    }
}
