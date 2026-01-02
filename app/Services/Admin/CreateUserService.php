<?php

namespace App\Services\Admin;

use App\Http\Requests\Admin\CreateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CreateUserService
{
   public function create(CreateUserRequest $request)
{
    try {
        $photoPath = null;

        if ($request->hasFile('photo')) {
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

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('123456'), // temporary or generate dynamically
            'photo' => $photoPath,
            'phone' => $request->phone,
            'role' => $request->role,
            'description' => $request->description,
        ]);

        return [
            'success' => true,
            'message' => 'User created successfully!',
            'data' => $user
        ];

    } catch (\Throwable $e) {
        return [
            'success' => false,
            'message' => $e->getMessage(),
        ];
    }
}

    public function getAllUsers()
    {
        return User::all();
    }
    
}