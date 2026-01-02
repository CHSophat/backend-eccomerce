<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    
    public function index()
    {
        return response()->json(
            ProductImage::with('product')->latest()->get()
        );
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'image_url'  => 'required|string|max:255',
            'is_primary' => 'boolean'
        ]);

        $image = ProductImage::create($data);

        return response()->json([
            'message' => 'Product image created successfully',
            'data' => $image
        ], 201);
    }

   
    public function show($id)
    {
        return response()->json(
            ProductImage::with('product')->findOrFail($id)
        );
    }

   
    public function update(Request $request, $id)
    {
        $image = ProductImage::findOrFail($id);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'image_url'  => 'required|string|max:255',
            'is_primary' => 'boolean'
        ]);

        $image->update($data);

        return response()->json([
            'message' => 'Product image updated successfully',
            'data' => $image
        ]);
    }

    /** DELETE /api/product-images/{id} */
    public function destroy($id)
    {
        ProductImage::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Product image deleted successfully'
        ]);
    }
}
