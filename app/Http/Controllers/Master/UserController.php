<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\BaseController;
use App\Models\Role;
use App\Models\Organization;
use App\Models\User;
use App\Services\Master\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends BaseController
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $users  = $this->userService->paginateView($search, $limit);
        return view('pages.master.users.index', compact('users'));
    }

    public function list(Request $request): mixed
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $users  = $this->userService->paginateView($search, $limit);
        return view('pages.master.users.list', compact('users'));
    }

    public function create(): View
    {
        $roles         = Role::select('id', 'name')->where('active', 1)->get();
        $organizations = Organization::select('id', 'name')->where('active', 1)->get();
        $menus         = \App\Models\Menu::with(['parent.parent'])->orderBy('sort', 'asc')->get();
        return view('pages.master.users.modal-create', compact('roles', 'organizations', 'menus'));
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'name'            => 'required|string|max:100',
                'email'           => 'required|email|unique:users',
                'password'        => 'required|string|min:6',
                'role_id'         => 'nullable|exists:roles,id',
                'organization_id' => 'nullable|exists:organizations,id',
                'is_active'       => 'nullable|boolean',
            ]);
            $data['is_active'] = $request->has('is_active') ? 1 : 0;
            $user = $this->userService->createUser($data);
            
            // Sync user menus
            $user->menus()->sync($request->input('usermenu', []));
            
            return $this->jsonResponse($user, 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            return $this->jsonError($e->getMessage());
        }
    }

    public function edit(string $id): View
    {
        $decryptedId = decrypt($id);
        $user          = User::with('role')->findOrFail($decryptedId);
        $roles         = Role::select('id', 'name')->where('active', 1)->get();
        $organizations = Organization::select('id', 'name')->where('active', 1)->get();
        $menus         = \App\Models\Menu::with(['parent.parent'])->orderBy('sort', 'asc')->get();
        $userMenus     = $user->menus->pluck('id')->toArray();
        return view('pages.master.users.modal-edit', compact('user', 'roles', 'organizations', 'menus', 'userMenus'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $user = User::findOrFail($decryptedId);
            $data = $request->validate([
                'name'            => 'required|string|max:100',
                'email'           => 'required|email|unique:users,email,' . $user->id,
                'password'        => 'nullable|string|min:6',
                'role_id'         => 'nullable|exists:roles,id',
                'organization_id' => 'nullable|exists:organizations,id',
                'is_active'       => 'nullable|boolean',
            ]);
            $data['is_active'] = $request->has('is_active') ? 1 : 0;
            if (empty($data['password'])) {
                unset($data['password']);
            }
            $this->userService->updateUser($user, $data);
            
            // Sync user menus
            $user->menus()->sync($request->input('usermenu', []));
            
            return $this->jsonResponse($user, 'User berhasil diperbarui.');
        } catch (\Exception $e) {
            return $this->jsonError($e->getMessage());
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $user = User::findOrFail($decryptedId);
            $this->userService->deleteUser($user);
            return $this->jsonResponse(null, 'User berhasil dihapus.');
        } catch (\Exception $e) {
            return $this->jsonError($e->getMessage());
        }
    }
}
