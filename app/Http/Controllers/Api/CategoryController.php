<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // عرض كل الأقسام
    public function index()
    {
        $categories = Category::with('books')->get();

        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }

    // إضافة قسم جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    // عرض قسم معين
    public function show(string $id)
    {
        $category = Category::with('books')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $category
        ]);
    }

    // تعديل قسم
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    // حذف قسم
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->books()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Cannot delete category because it has books'
            ], 409);
        }

        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}