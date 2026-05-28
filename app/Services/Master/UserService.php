<?php

namespace App\Services\Master;

use App\Services\BaseService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserService extends BaseService
{
    public function getDatatable(Request $request)
    {
        $query = User::query();

        // Implement simple search
        if ($request->has('search') && !empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
        }

        $totalRecords = User::count();
        $filteredRecords = $query->count();

        if ($request->has('start') && $request->has('length')) {
            $query->skip($request->start)->take($request->length);
        }

        $data = $query->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'action' => '
                    <button class="btn btn-sm btn-primary btn-edit" data-id="'.$user->id.'">Edit</button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="'.$user->id.'">Delete</button>
                '
            ];
        });

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

    public function paginateView(?string $search = null, int $limit = 10)
    {
        return User::with(['role'])
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%"))
            ->paginate($limit);
    }

    public function createUser(array $data)
    {
        return $this->executeInTransaction(function () use ($data) {
            $data['password'] = Hash::make($data['password']);
            return User::create($data);
        });
    }

    public function updateUser(User $user, array $data)
    {
        return $this->executeInTransaction(function () use ($user, $data) {
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            $user->update($data);
            return $user;
        });
    }

    public function deleteUser(User $user)
    {
        return $this->executeInTransaction(function () use ($user) {
            $user->delete();
        });
    }
}
