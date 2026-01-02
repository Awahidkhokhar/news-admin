<?php

namespace App\Services\Admin;

use App\Models\Category;

class CategoryService
{
    public function create($request)
    {
        try {
            $category = Category::create([
                'english_title' => $request->english_title,
                'sindhi_title'  => $request->sindhi_title,
                'urdu_title'    => $request->urdu_title,
            ]);

            return [
                'success' => true,
                'message' => 'Category added successfully!',
                'data'    => $category,
            ];

        } catch (\Throwable $e) {
            info('CategoryService Error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to create category: ' . $e->getMessage(),
            ];
        }
    }
}