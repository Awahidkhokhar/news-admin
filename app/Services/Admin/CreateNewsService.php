<?php

namespace App\Services\Admin;

use App\Http\Requests\Admin\CreateNewsRequest;
use App\Models\News;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CreateNewsService
{
    /**
     * Create news article with processed images.
     *
     * @param CreateNewsRequest $request
     * @return bool
     * @throws \Throwable
     */
    public function create(CreateNewsRequest $request)
    {
        try {
            // Check if image uploaded
            if (!$request->hasFile('featured_image')) {
                throw new \Exception('Image not uploaded.');
            }

            $uploaded = $request->file('featured_image');

            // Dynamic folder: year/month/day
            $datePath   = now()->format('Y/m/d');
            $basePath   = "news/featured/{$datePath}";
            $thumbsPath = "{$basePath}/thumbs";
            $fullPath   = "{$basePath}/full";

            // Ensure folders exist
            Storage::disk('public')->makeDirectory($thumbsPath);
            Storage::disk('public')->makeDirectory($fullPath);

            // Generate unique filename
            $filename = uniqid() . '.' . $uploaded->getClientOriginalExtension();

            // Initialize Intervention Image manager correctly for this Image library version
            // Use the GD driver factory to get an ImageManager instance
            $manager = ImageManager::gd();

            // Create full-size image (1160x692)
            $fullImage = $manager->read($uploaded->getRealPath());
            $fullImage->cover(1160, 692);

            // Create thumbnail (280x172)
            $thumbImage = $manager->read($uploaded->getRealPath());
            $thumbImage->cover(280, 172);

            // Encode and store images
            $fullEncoded = $fullImage->encode();
            $thumbEncoded = $thumbImage->encode();

            Storage::disk('public')->put("{$fullPath}/{$filename}", $fullEncoded);
            Storage::disk('public')->put("{$thumbsPath}/{$filename}", $thumbEncoded);

            // File paths for DB
            $fullImagePath  = "{$fullPath}/{$filename}";
            $thumbImagePath = "{$thumbsPath}/{$filename}";
            
            // Create News record. Fallback author_id to currently authenticated user if not provided.
            News::create([
                'medium_id'                => $request->medium_id,
                'category_id'              => $request->category_id,
                'author_id'                => $request->author_id ?? Auth::id(),
                'title'                    => $request->title,
                'slug'                     => str()->slug($request->title),
                'featured_image'           => $fullImagePath,
                'featured_image_thumbnail' => $thumbImagePath,
                'meta_title'               => $request->meta_title,
                'meta_keywords'            => $request->meta_keywords,
                'meta_description'         => $request->meta_description,
                'description'              => $request->description,
                'status'                   => 'pending',
                'published_at'             => now(),
            ]);

            return true;
        } catch (\Throwable $e) {
            // Log the exception with context and rethrow so controller can return error
            Log::error('CreateNewsService#create error', ['exception' => $e]);
            throw $e;
        }
    }

}