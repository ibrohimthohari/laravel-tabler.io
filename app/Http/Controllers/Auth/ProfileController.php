<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    protected ProfileService $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function show(): View
    {
        $user = auth()->user();
        return view('pages.auth.profile', compact('user'));
    }

    public function update(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . auth()->id(),
                'password' => 'nullable|string|min:8|confirmed',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $user = $this->profileService->updateProfile(auth()->id(), $validated);

            return $this->respondSuccess([
                'user' => $user,
            ], 'Profile updated successfully.');
        } catch (\Exception $e) {
            return $this->respondServerError($e);
        }
    }
}
