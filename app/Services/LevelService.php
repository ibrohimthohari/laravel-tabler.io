<?php

namespace App\Services;

use App\Models\Level;
use Yajra\DataTables\Facades\DataTables;

class LevelService
{
    public function paginate($request)
    {
        $query = Level::query();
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
        return Level::when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->paginate($limit);
    }

    public function list()
    {
        return Level::select('id', 'name', 'code')->get();
    }

    public function create(array $data)
    {
        return Level::create($data);
    }

    public function update($id, array $data)
    {
        $level = Level::findOrFail($id);
        $level->update($data);
        return $level;
    }

    public function delete($id)
    {
        $level = Level::findOrFail($id);
        $level->delete();
        return $level;
    }

    public function find($id)
    {
        return Level::findOrFail($id);
    }
}
