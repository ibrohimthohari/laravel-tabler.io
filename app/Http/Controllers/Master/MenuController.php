<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    protected MenuService $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $menus  = $this->menuService->paginateView($search, $limit);
        return view('pages.master.menu.index', compact('menus'));
    }

    public function list(Request $request): mixed
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $menus  = $this->menuService->paginateView($search, $limit);
        return view('pages.master.menu.list', compact('menus'));
    }

    public function create(Request $request): View
    {
        $parentMenus = $this->menuService->list();
        $parentId = $request->query('parent_id') ? decrypt($request->query('parent_id')) : null;
        return view('pages.master.menu.modal-create', compact('parentMenus', 'parentId'));
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $request->merge([
                'active' => $request->has('active') ? 1 : 0,
                'visible' => $request->has('visible') ? 1 : 0,
            ]);
            $validated = $request->validate([
                'parent_id' => 'nullable|exists:menu,id',
                'name' => 'required|string|max:100',
                'code' => 'required|string|max:50|unique:menu,code',
                'route' => 'nullable|string|max:255',
                'url' => 'nullable|string|max:255',
                'icon' => 'nullable|string|max:50',
                'placement' => 'required|in:sidebar,navbar,both',
                'sort' => 'required|integer|min:0',
                'permission_key' => 'nullable|string|max:100',
                'active' => 'boolean',
                'visible' => 'boolean',
            ]);
            $menu = $this->menuService->create($validated);
            return $this->respondSuccess($menu, 'Menu created successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function edit(string $id): View
    {
        $decryptedId = decrypt($id);
        $menu = $this->menuService->find($decryptedId);
        $parentMenus = $this->menuService->list();
        return view('pages.master.menu.modal-edit', compact('menu', 'parentMenus'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $request->merge([
                'active' => $request->has('active') ? 1 : 0,
                'visible' => $request->has('visible') ? 1 : 0,
            ]);
            $validated = $request->validate([
                'parent_id' => 'nullable|exists:menu,id',
                'name' => 'required|string|max:100',
                'code' => 'required|string|max:50|unique:menu,code,' . $decryptedId,
                'route' => 'nullable|string|max:255',
                'url' => 'nullable|string|max:255',
                'icon' => 'nullable|string|max:50',
                'placement' => 'required|in:sidebar,navbar,both',
                'sort' => 'required|integer|min:0',
                'permission_key' => 'nullable|string|max:100',
                'active' => 'boolean',
                'visible' => 'boolean',
            ]);
            $menu = $this->menuService->update($decryptedId, $validated);
            return $this->respondSuccess($menu, 'Menu updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $this->menuService->delete($decryptedId);
            return $this->respondSuccess(null, 'Menu deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function getMenuTree(): JsonResponse
    {
        try {
            $menus = $this->menuService->getMenuTree();
            return $this->respondSuccess($menus);
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
