<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'app_name',
                'value' => 'Enterprise Starter Kit',
                'group' => 'general',
                'description' => 'Nama aplikasi',
                'active' => true,
            ],
            [
                'key' => 'app_description',
                'value' => 'Laravel Enterprise Starter Kit',
                'group' => 'general',
                'description' => 'Deskripsi aplikasi',
                'active' => true,
            ],
            [
                'key' => 'app_logo',
                'value' => '',
                'group' => 'general',
                'description' => 'Logo aplikasi',
                'active' => true,
            ],
            [
                'key' => 'app_logo_width',
                'value' => '120',
                'group' => 'general',
                'description' => 'Lebar logo aplikasi (px)',
                'active' => true,
            ],
            [
                'key' => 'app_logo_height',
                'value' => '30',
                'group' => 'general',
                'description' => 'Tinggi logo aplikasi (px)',
                'active' => true,
            ],
            [
                'key' => 'app_icon',
                'value' => '',
                'group' => 'general',
                'description' => 'Favicon/Icon aplikasi',
                'active' => true,
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Enterprise Admin',
                'group' => 'mail',
                'description' => 'Nama pengirim email',
                'active' => true,
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'admin@enterprise.com',
                'group' => 'mail',
                'description' => 'Alamat email pengirim',
                'active' => true,
            ],
            [
                'key' => 'pagination_size',
                'value' => '10',
                'group' => 'system',
                'description' => 'Jumlah data per halaman',
                'active' => true,
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Jakarta',
                'group' => 'system',
                'description' => 'Zona waktu aplikasi',
                'active' => true,
            ],
            [
                'key' => 'locale',
                'value' => 'id',
                'group' => 'system',
                'description' => 'Bahasa default aplikasi',
                'active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'description' => $setting['description'],
                    'active' => $setting['active'],
                ]
            );
        }
    }
}
