<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\UpdateUserRequest;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UpdateUserService
{
    const INACTIVE = 0;
    const ACTIVE = 1;

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $photoPath = $user->photo; // keep existing photo if no new photo

            // ✅ Handle photo upload exactly like CreateUserService
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                    Storage::disk('public')->delete($user->photo);
                }

                $uploaded = $request->file('photo');
                $datePath = now()->format('Y/m/d');
                $basePath = "users/photos/{$datePath}";
                Storage::disk('public')->makeDirectory($basePath);

                $filename = uniqid() . '.' . $uploaded->getClientOriginalExtension();

                $manager = new ImageManager(new Driver());
                $image = $manager->read($uploaded->getRealPath());
                $image->scale(width: 400);
                $encoded = $image->encode();

                Storage::disk('public')->put("{$basePath}/{$filename}", $encoded);
                $photoPath = "{$basePath}/{$filename}";
            }
            
            // Update user fields
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'role' => $request->role,
                'description' => $request->description,
                'photo' => $photoPath,
                'status'=> $request->status==='on' ? self::ACTIVE : self::INACTIVE,
            
            ]);

            return [
                'success' => true,
                'message' => 'User updated successfully!',
                'user' => $user
            ];

        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}