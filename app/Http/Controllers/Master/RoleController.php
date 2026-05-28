<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $roles  = $this->roleService->paginateView($search, $limit);
        return view('pages.master.roles.index', compact('roles'));
    }

    public function list(Request $request): mixed
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $roles  = $this->roleService->paginateView($search, $limit);
        return view('pages.master.roles.list', compact('roles'));
    }

    public function create(): View
    {
        $levels = \App\Models\Level::select('id', 'name')->where('active', 1)->get();
        $menus  = \App\Models\Menu::with(['parent.parent'])->orderBy('sort', 'asc')->get();
        return view('pages.master.roles.modal-create', compact('levels', 'menus'));
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $request->merge([
                'active' => $request->has('is_active') ? 1 : 0,
            ]);
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'level_id' => 'required|exists:levels,id',
                'active' => 'boolean',
            ]);
            $role = $this->roleService->create($validated);
            
            // Sync menus if rolemenu parameter is present in request
            if ($request->has('rolemenu')) {
                $role->menus()->sync($request->input('rolemenu', []));
            }
            
            return $this->respondSuccess($role, 'Role created successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function edit(string $id): View
    {
        $decryptedId = decrypt($id);
        $role   = $this->roleService->find($decryptedId);
        $levels = \App\Models\Level::select('id', 'name')->where('active', 1)->get();
        
        $menus = \App\Models\Menu::with(['parent.parent'])->orderBy('sort', 'asc')->get();
        $roler = $role->menus->pluck('id')->toArray();
        
        return view('pages.master.roles.modal-edit', compact('role', 'levels', 'menus', 'roler'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $request->merge([
                'active' => $request->has('is_active') ? 1 : 0,
            ]);
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'level_id' => 'required|exists:levels,id',
                'active' => 'boolean',
            ]);
            $role = $this->roleService->update($decryptedId, $validated);
            
            // Sync menus
            $role->menus()->sync($request->input('rolemenu', []));
            
            return $this->respondSuccess($role, 'Role updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function getMenus(string $id): JsonResponse
    {
        try {
            $role = \App\Models\Role::findOrFail($id);
            $menuIds = $role->menus->pluck('id')->toArray();
            return $this->respondSuccess($menuIds, 'Fetched menus for role successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $this->roleService->delete($decryptedId);
            return $this->respondSuccess(null, 'Role deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
