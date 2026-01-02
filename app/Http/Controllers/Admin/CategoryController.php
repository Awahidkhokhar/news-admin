<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use App\DataTables\CategoriesDataTable;
class CategoryController extends Controller
{
    public function getAllCategories(CategoriesDataTable $dataTable)
    {
        return $dataTable->render('admin.templates.category.categories');

    }
    // {
    //     $categories = Category::all();
    //     return $this->loadAdminView('category.categories', compact('categories'));
    // }

    public function create()
    {
        return $this->loadAdminView('category.add_category');
    }

    public function store(Request $request)
    {
        // ✅ Use Validator instead of $request->validate()
        $validator = Validator::make($request->all(), [
            'english_title' => 'required|string|max:255',
            'sindhi_title'  => 'required|string|max:255',
            'urdu_title'    => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            // Return JSON with error messages for fetch()
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            Category::create([
                'english_title' => $request->english_title,
                'sindhi_title'  => $request->sindhi_title,
                'urdu_title'    => $request->urdu_title,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category added successfully!',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return $this->loadAdminView('category.edit_category', compact('category'));
    }
    public function update(Request $request, $id)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'english_title' => 'required|string|max:255',
            'sindhi_title'  => 'required|string|max:255',
            'urdu_title'    => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $category = Category::findOrFail($id);
            $category->update([
                'english_title' => $request->english_title,
                'sindhi_title'  => $request->sindhi_title,
                'urdu_title'    => $request->urdu_title,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully!',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function delete($id)
    {
        $isDeleted = Category::destroy($id);
        if (!$isDeleted) {
            return redirect()->back()->with('error', 'Category not found.');
        }
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}