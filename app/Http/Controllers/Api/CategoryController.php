<?php

// app/Http/Controllers/Api/CategoryController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /** GET /api/categories */
    public function index()
    {
        return response()->json(
            Category::with('children')->get()
        );
    }

    /** POST /api/categories */
    public function store(Request $request)
    {
        $data = $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'name'      => 'required|string|max:100',
            'status'    => 'in:active,inactive'
        ]);

        $data['slug'] = Str::slug($data['name']);

        $category = Category::create($data);

        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    /** GET /api/categories/{id} */
    public function show($id)
    {
        return response()->json(
            Category::with('children')->findOrFail($id)
        );
    }

    /** PUT /api/categories/{id} */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'name'      => 'required|string|max:100',
            'status'    => 'in:active,inactive'
        ]);

        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return response()->json([
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    /** DELETE /api/categories/{id} */
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Category deleted successfully'
        ]);
    }
}

