<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    public function getGrouped()
    {
        return Setting::where('active', true)->get()->groupBy('group');
    }

    public function update(array $data)
    {
        foreach ($data as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }
        return true;
    }

    public function get($key, $default = null)
    {
        $setting = Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}
