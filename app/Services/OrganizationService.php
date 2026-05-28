<?php

namespace App\Services;

use App\Models\Organization;
use Yajra\DataTables\Facades\DataTables;

class OrganizationService
{
    public function paginate($request)
    {
        $query = Organization::query();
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
        return Organization::when($search, function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        })->paginate($limit);
    }

    public function list()
    {
        return Organization::select('id', 'name', 'code')->get();
    }

    public function create(array $data)
    {
        return Organization::create($data);
    }

    public function update($id, array $data)
    {
        $org = Organization::findOrFail($id);
        $org->update($data);
        return $org;
    }

    public function delete($id)
    {
        $org = Organization::findOrFail($id);
        $org->delete();
        return $org;
    }

    public function find($id)
    {
        return Organization::findOrFail($id);
    }
}
