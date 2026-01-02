<?php

namespace App\Services\Admin;

use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class UpdateNewsService
{
    public function update(UpdateNewsRequest $request, $id)
    {
        try {
            $news = News::findOrFail($id);

            // Update basic fields
            $news->category_id = $request->category_id;
            $news->title = $request->title;
            $news->description = $request->description;
            $news->meta_title = $request->meta_title;
            $news->meta_keywords = $request->meta_keywords;
            $news->meta_description = $request->meta_description;
            $news->status = $request->status;

            // ✅ Handle new image upload
            if ($request->hasFile('featured_image')) {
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

                // Initialize Intervention Image Manager (v3)
                $manager = new ImageManager(new Driver());

                // Create full-size image (1160x692)
                $fullImage = $manager->read($uploaded->getRealPath());
                $fullImage->cover(1160, 692);
                $fullEncoded = $fullImage->encode();
                Storage::disk('public')->put("{$fullPath}/{$filename}", $fullEncoded);

                // Create thumbnail (280x172)
                $thumbImage = $manager->read($uploaded->getRealPath());
                $thumbImage->cover(280, 172);
                $thumbEncoded = $thumbImage->encode();
                Storage::disk('public')->put("{$thumbsPath}/{$filename}", $thumbEncoded);

                // File paths for DB
                $fullImagePath  = "{$fullPath}/{$filename}";
                $thumbImagePath = "{$thumbsPath}/{$filename}";

                // Delete old images if they exist
                if (!empty($news->featured_image)) {
                    Storage::disk('public')->delete($news->featured_image);
                }
                if (!empty($news->featured_image_thumbnail)) {
                    Storage::disk('public')->delete($news->featured_image_thumbnail);
                }

                // Save new image paths
                $news->featured_image = $fullImagePath;
                $news->featured_image_thumbnail = $thumbImagePath;
            }

            $news->save();

            return true;

        } catch (\Throwable $e) {
            return false;
        }
    }
}