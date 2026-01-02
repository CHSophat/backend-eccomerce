<?php

// app/Http/Controllers/Api/ReviewController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** GET /api/reviews */
    public function index()
    {
        return response()->json(
            Review::with(['user', 'product'])->latest()->get()
        );
    }

    /** POST /api/reviews */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|between:1,5',
            'comment'    => 'nullable|string',
            'status'     => 'in:pending,approved,rejected',
        ]);

        $review = Review::create($data);

        return response()->json([
            'message' => 'Review created successfully',
            'data' => $review
        ], 201);
    }

    /** GET /api/reviews/{id} */
    public function show($id)
    {
        return response()->json(
            Review::with(['user', 'product'])->findOrFail($id)
        );
    }

    /** PUT /api/reviews/{id} */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|between:1,5',
            'comment'    => 'nullable|string',
            'status'     => 'in:pending,approved,rejected',
        ]);

        $review->update($data);

        return response()->json([
            'message' => 'Review updated successfully',
            'data' => $review
        ]);
    }

    /** DELETE /api/reviews/{id} */
    public function destroy($id)
    {
        Review::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }
}

