<?php

namespace App\Services\Menu;

use App\Repositories\MenuRepository;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    protected MenuRepository $menuRepository;

    public function __construct(MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    public function getSidebarMenus()
    {
        return $this->getMenus('sidebar');
    }

    public function getNavbarMenus()
    {
        return $this->getMenus('navbar');
    }

    protected function getMenus(string $placement)
    {
        $user = auth()->user();
        if (!$user) {
            return collect([]);
        }

        $menuIds = $this->menuRepository->getAccessibleMenuIds($user);
        if (empty($menuIds)) {
            return collect([]);
        }

        $treeIds = $this->menuRepository->getTreeViewIds($menuIds);
        if (empty($treeIds)) {
            return collect([]);
        }

        // Build Eloquent tree without caching to prevent unserialization issues
        $menus = \App\Models\Menu::with(['child' => function($q) use ($treeIds, $placement) {
            $q->whereIn('id', $treeIds)
              ->where(function($q) use ($placement) {
                  $q->where('placement', $placement)->orWhere('placement', 'both');
              })
              ->orderBy('sort', 'asc')
              ->with(['child' => function($q) use ($treeIds, $placement) {
                  $q->whereIn('id', $treeIds)
                    ->where(function($q) use ($placement) {
                        $q->where('placement', $placement)->orWhere('placement', 'both');
                    })
                    ->orderBy('sort', 'asc')
                    ->with('lang');
              }, 'lang']);
        }, 'lang'])
        ->whereIn('id', $treeIds)
        ->whereNull('parent_id')
        ->where(function($q) use ($placement) {
            $q->where('placement', $placement)->orWhere('placement', 'both');
        })
        ->orderBy('sort', 'asc')
        ->get();

        return $menus;
    }

    public function refreshMenu(): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }
        $this->menuRepository->clearMenuCache($user->id);
    }

    public function buildMenuTree(array $menus): array
    {
        $tree = [];
        $children = [];

        foreach ($menus as $menu) {
            if ($menu['parent_id'] === null) {
                $tree[] = $menu;
            } else {
                $children[$menu['parent_id']][] = $menu;
            }
        }

        $this->assignChildren($tree, $children);

        return $tree;
    }

    protected function assignChildren(array &$items, array &$children): void
    {
        foreach ($items as &$item) {
            if (isset($children[$item['id']])) {
                $item['children'] = $children[$item['id']];
                $this->assignChildren($item['children'], $children);
            }
        }
    }

    public function markActiveMenu(array &$menus, ?string $currentPath = null): bool
    {
        $hasActive = false;
        $currentPath = $currentPath ?? request()->path();

        foreach ($menus as &$menu) {
            $link = ltrim($menu['url'] ?? '', '/');
            $isActive = $link !== '' && $link !== '#' && ($currentPath === $link || str_starts_with($currentPath, $link . '/'));

            if (!empty($menu['children'])) {
                $childActive = $this->markActiveMenu($menu['children'], $currentPath);
                if ($childActive) {
                    $isActive = true;
                }
            }

            $menu['route_active'] = $isActive;
            if ($isActive) {
                $hasActive = true;
            }
        }

        return $hasActive;
    }
}
