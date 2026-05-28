<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\LevelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LevelController extends Controller
{
    protected LevelService $levelService;

    public function __construct(LevelService $levelService)
    {
        $this->levelService = $levelService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $levels = $this->levelService->paginateView($search, $limit);
        return view('pages.master.levels.index', compact('levels'));
    }

    public function list(Request $request): mixed
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $levels = $this->levelService->paginateView($search, $limit);
        return view('pages.master.levels.list', compact('levels'));
    }

    public function create(): View
    {
        return view('pages.master.levels.modal-create');
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50|unique:levels,code',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);
            $level = $this->levelService->create($validated);
            return $this->respondSuccess($level, 'Level created successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function edit(string $id): View
    {
        $decryptedId = decrypt($id);
        $level = $this->levelService->find($decryptedId);
        return view('pages.master.levels.modal-edit', compact('level'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50|unique:levels,code,' . $decryptedId,
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);
            $level = $this->levelService->update($decryptedId, $validated);
            return $this->respondSuccess($level, 'Level updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $this->levelService->delete($decryptedId);
            return $this->respondSuccess(null, 'Level deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
