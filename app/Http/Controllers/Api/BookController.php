<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // عرض كل الكتب
    public function index(Request $request)
    {
        $query = Book::with('category');

        // البحث باسم الكتاب
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // فلترة الكتب حسب القسم
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $books
        ]);
    }

    // إضافة كتاب جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Book created successfully',
            'data' => $book->load('category')
        ], 201);
    }

    // عرض كتاب معين
    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $book
        ]);
    }

    // تعديل كتاب
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
        ]);

        $book->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Book updated successfully',
            'data' => $book->load('category')
        ]);
    }

    // حذف كتاب
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Book deleted successfully'
        ]);
    }
}