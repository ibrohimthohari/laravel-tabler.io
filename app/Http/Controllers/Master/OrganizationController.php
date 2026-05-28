<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    protected OrganizationService $organizationService;

    public function __construct(OrganizationService $organizationService)
    {
        $this->organizationService = $organizationService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $organizations = $this->organizationService->paginateView($search, $limit);
        return view('pages.master.organizations.index', compact('organizations'));
    }

    public function list(Request $request): mixed
    {
        $search = $request->input('search');
        $limit  = $request->input('limit', 10);
        $organizations = $this->organizationService->paginateView($search, $limit);
        return view('pages.master.organizations.list', compact('organizations'));
    }

    public function create(): View
    {
        return view('pages.master.organizations.create');
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|string|max:255',
                'code' => 'nullable|string|max:50|unique:organizations,code',
                'is_active' => 'boolean',
            ]);
            $org = $this->organizationService->create($validated);
            return $this->respondSuccess($org, 'Organization created successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function edit(string $id): View
    {
        $decryptedId = decrypt($id);
        $org = $this->organizationService->find($decryptedId);
        return view('pages.master.organizations.edit', compact('org'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|string|max:255',
                'code' => 'nullable|string|max:50|unique:organizations,code,' . $decryptedId,
                'is_active' => 'boolean',
            ]);
            $org = $this->organizationService->update($decryptedId, $validated);
            return $this->respondSuccess($org, 'Organization updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $decryptedId = decrypt($id);
            $this->organizationService->delete($decryptedId);
            return $this->respondSuccess(null, 'Organization deleted successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
