<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function updateProfile($id, array $data)
    {
        $user = User::findOrFail($id);
        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        if (isset($data['password']) && $data['password']) {
            $updateData['password'] = Hash::make($data['password']);
        }
        if (isset($data['avatar'])) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $updateData['avatar'] = $data['avatar']->store('avatars', 'public');
        }
        $user->update($updateData);
        return $user;
    }
}
