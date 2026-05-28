<?php

namespace App\Services;

use App\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleService
{
    public function paginate($request)
    {
        $query = Role::query();
        return DataTables::of($query)
            ->addIndexColumn()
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
        return Role::with(['level'])
            ->withCount('users')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->paginate($limit);
    }

    public function list()
    {
        return Role::select('id', 'name')->get();
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function update($id, array $data)
    {
        $role = Role::findOrFail($id);
        $role->update($data);
        return $role;
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return $role;
    }

    public function find($id)
    {
        return Role::findOrFail($id);
    }
}
