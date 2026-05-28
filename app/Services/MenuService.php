<?php

namespace App\Services;

use App\Models\Menu;
use Yajra\DataTables\Facades\DataTables;

class MenuService
{
    public function paginate($request)
    {
        $query = Menu::with('parent')->orderBy('sort');
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('parent_name', function ($row) {
                return $row->parent ? $row->parent->name : '-';
            })
            ->addColumn('action', function ($row) {
                $btn = '<button class="btn btn-sm btn-warning edit-btn" data-id="' . encrypt($row->id) . '"><i class="ti ti-edit"></i></button>';
                $btn .= ' <button class="btn btn-sm btn-danger delete-btn" data-id="' . encrypt($row->id) . '"><i class="ti ti-trash"></i></button>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function paginateView(?string $search = null, int $limit = 10)
    {
        return Menu::with('parent')
            ->when($search, function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('route', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%");
            })
            ->orderBy('tree_view')
            ->paginate($limit);
    }

    public function list()
    {
        return Menu::select('id', 'name', 'parent_id')->orderBy('sort')->get();
    }

    public function getMenuTree()
    {
        return Menu::with('parent')->orderBy('tree_view')->get();
    }

    public function create(array $data)
    {
        if (!empty($data['parent_id'])) {
            $parent = Menu::find($data['parent_id']);
            $data['menu_level'] = $parent->menu_level + 1;
        } else {
            $data['menu_level'] = 1;
        }

        $menu = Menu::create($data);

        if (!empty($data['parent_id'])) {
            $parent = Menu::find($data['parent_id']);
            $menu->tree_view = $parent->tree_view . '/' . str_pad($menu->id, 5, '0', STR_PAD_LEFT);
        } else {
            $menu->tree_view = '/' . str_pad($menu->id, 5, '0', STR_PAD_LEFT);
        }
        $menu->save();

        return $menu;
    }

    public function update($id, array $data)
    {
        $menu = Menu::findOrFail($id);
        $oldParentId = $menu->parent_id;

        if (array_key_exists('parent_id', $data) && $data['parent_id'] != $oldParentId) {
            if (!empty($data['parent_id'])) {
                $parent = Menu::find($data['parent_id']);
                $data['menu_level'] = $parent->menu_level + 1;
                $data['tree_view'] = $parent->tree_view . '/' . str_pad($id, 5, '0', STR_PAD_LEFT);
            } else {
                $data['menu_level'] = 1;
                $data['tree_view'] = '/' . str_pad($id, 5, '0', STR_PAD_LEFT);
            }
        }

        $menu->update($data);

        if (array_key_exists('parent_id', $data) && $data['parent_id'] != $oldParentId) {
            $this->updateDescendantsTreeView($menu);
        }

        return $menu;
    }

    protected function updateDescendantsTreeView(Menu $menu)
    {
        $children = Menu::where('parent_id', $menu->id)->get();
        foreach ($children as $child) {
            $child->menu_level = $menu->menu_level + 1;
            $child->tree_view = $menu->tree_view . '/' . str_pad($child->id, 5, '0', STR_PAD_LEFT);
            $child->save();
            $this->updateDescendantsTreeView($child);
        }
    }

    public function delete($id)
    {
        $menu = Menu::findOrFail($id);
        Menu::where('parent_id', $id)->update(['parent_id' => null]);
        $menu->delete();
        return $menu;
    }

    public function find($id)
    {
        return Menu::findOrFail($id);
    }
}
