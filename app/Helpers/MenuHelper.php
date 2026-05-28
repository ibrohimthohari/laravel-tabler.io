<?php

use App\Services\Menu\MenuService;
use Illuminate\Support\Facades\App;

if (!function_exists('getMenu')) {
    function getMenu()
    {
        return app(MenuService::class)->getSidebarMenus();
    }
}

if (!function_exists('getSidebarMenu')) {
    function getSidebarMenu()
    {
        return app(MenuService::class)->getSidebarMenus();
    }
}

if (!function_exists('getNavbarMenu')) {
    function getNavbarMenu()
    {
        return app(MenuService::class)->getNavbarMenus();
    }
}

if (!function_exists('refreshMenu')) {
    function refreshMenu(): void
    {
        app(MenuService::class)->refreshMenu();
    }
}

if (!function_exists('isActiveRoute')) {
    function isActiveRoute(?string $route): string
    {
        if (!$route || $route === '#' || $route === '') {
            return '';
        }
        $path = ltrim($route, '/');
        return request()->is($path, $path . '/*') ? 'active' : '';
    }
}

if (!function_exists('menuLabel')) {
    function menuLabel($menu): string
    {
        if (is_object($menu)) {
            return $menu->lang->first()?->pivot?->mark ?? $menu->name ?? '';
        }
        return $menu['label'] ?? $menu['name'] ?? '';
    }
}

if (!function_exists('menuUrl')) {
    function menuUrl($menu): string
    {
        if (is_object($menu)) {
            $url = $menu->route ?? $menu->url ?? '#';
        } else {
            $url = $menu['route'] ?? $menu['url'] ?? '#';
        }
        
        if ($url === '#' || !$url) return '#';
        return url($url);
    }
}

if (!function_exists('isMenuActive')) {
    function isMenuActive($menu): bool
    {
        $children = [];
        if (is_object($menu)) {
            if (isset($menu->child)) {
                $children = $menu->child;
            } elseif (isset($menu->children)) {
                $children = $menu->children;
            }
        } else {
            $children = $menu['children'] ?? $menu['child'] ?? [];
        }

        // If it has children, check if any of them is active
        if ($children && count($children) > 0) {
            foreach ($children as $child) {
                if (isMenuActive($child)) {
                    return true;
                }
            }
            return false;
        }

        // Otherwise, check if the current path matches the route/url
        $route = is_object($menu) ? ($menu->route ?? $menu->url) : ($menu['route'] ?? $menu['url'] ?? null);
        if (!$route || $route === '#') {
            return false;
        }

        $path = ltrim($route, '/');
        if ($path === '') {
            return request()->is('/');
        }
        return request()->is($path, $path . '/*');
    }
}
