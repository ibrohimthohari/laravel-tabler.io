<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class MenuRepository extends BaseRepository
{
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    protected function modelClass(): string
    {
        return Menu::class;
    }

    public function getAccessibleMenuIds(User $user): array
    {
        $menuIds = [];

        foreach ($user->menus as $um) {
            $menuIds[] = $um->id;
        }

        return array_unique($menuIds);
    }

    public function getTreeViewIds(array $menuIds): array
    {
        $menus = Menu::whereIn('id', $menuIds, 'and', false)->active()->get();
        $treeIds = [];

        foreach ($menus as $m) {
            $parts = explode(',', $m->tree_view ?? '');
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part !== '') {
                    $treeIds[$part] = true;
                }
            }
        }

        return array_keys($treeIds);
    }

    public function getRootMenus(array $treeIds, string $placement = 'both'): Collection
    {
        return Menu::whereIn('id', $treeIds, 'and', false)
            ->root()
            ->active()
            ->visible()
            ->placement($placement)
            ->orderBy('sort', 'asc')
            ->get();
    }

    public function getChildren(int $parentId, array $treeIds, string $placement = 'both'): Collection
    {
        return Menu::where('parent_id', '=', $parentId, 'and')
            ->whereIn('id', $treeIds, 'and', false)
            ->active()
            ->visible()
            ->placement($placement)
            ->orderBy('sort', 'asc')
            ->get();
    }

    public function buildMenuTree(?int $parentId, array $treeIds, string $placement = 'both', int $depth = 0): array
    {
        if ($depth > 10) {
            return [];
        }

        $items = $parentId === null
            ? $this->getRootMenus($treeIds, $placement)
            : $this->getChildren($parentId, $treeIds, $placement);

        $tree = [];
        foreach ($items as $item) {
            $children = $this->buildMenuTree($item->id, $treeIds, $placement, $depth + 1);
            $tree[] = [
                'id' => $item->id,
                'parent_id' => $item->parent_id,
                'name' => $item->name,
                'code' => $item->code,
                'route' => $item->route,
                'url' => $item->link,
                'icon' => $item->icon,
                'placement' => $item->placement,
                'sort' => $item->sort,
                'db_active' => $item->active,
                'visible' => $item->visible,
                'tree_view' => $item->tree_view,
                'label' => $item->lang->first()?->pivot?->mark ?? $item->name,
                'route_active' => false,
                'children' => $children,
            ];
        }

        return $tree;
    }

    public function clearMenuCache(int $userId): void
    {
        Cache::forget("menu_user_{$userId}_sidebar");
        Cache::forget("menu_user_{$userId}_navbar");
    }

    public function clearAllMenuCache(): void
    {
        // Cannot clear by pattern easily, so we rely on tagged cache or ttl
    }
}
