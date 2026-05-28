<?php

namespace App\Services;

use Yajra\DataTables\Facades\DataTables;

class ProductService
{
    public function paginate($request)
    {
        $query = \App\Models\Product::query();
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
}
