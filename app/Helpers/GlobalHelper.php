<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (!function_exists('formatRupiah')) {
    function formatRupiah($number): string
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, string $format = 'd/m/Y'): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->format($format);
    }
}

if (!function_exists('generateCode')) {
    function generateCode(string $prefix, $model, string $field = 'code', int $digits = 5): string
    {
        $lastRecord = $model::where($field, 'like', $prefix . '%')
            ->orderBy($field, 'desc')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->{$field}, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, $digits, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($file, string $path, ?string $name = null): string|false
    {
        $filename = $name ?? time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($path, $filename, 'public');
    }
}

if (!function_exists('deleteFile')) {
    function deleteFile(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}

if (!function_exists('isActiveRoute')) {
    function isActiveRoute($route, string $output = 'active'): string
    {
        if (is_array($route)) {
            foreach ($route as $r) {
                if (Route::is($r)) {
                    return $output;
                }
            }
        } elseif (Route::is($route)) {
            return $output;
        }

        return '';
    }
}

if (!function_exists('getInitials')) {
    function getInitials(string $name): string
    {
        $words = explode(' ', $name);
        $initials = '';

        foreach ($words as $word) {
            if (strlen($word) > 0) {
                $initials .= strtoupper($word[0]);
            }
        }

        return strlen($initials) > 2 ? substr($initials, 0, 2) : $initials;
    }
}

if (!function_exists('maskEmail')) {
    function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1] ?? '';

        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));

        return $maskedName . '@' . $domain;
    }
}

if (!function_exists('formatBytes')) {
    function formatBytes($bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        return round($bytes / pow(1024, $pow), $precision) . ' ' . $units[$pow];
    }
}

if (!function_exists('getSetting')) {
    function getSetting(string $key, $default = null)
    {
        return app(\App\Services\SettingService::class)->get($key, $default);
    }
}
