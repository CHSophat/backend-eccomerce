<?php

// app/Http/Controllers/Api/CartItemController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    /** GET /api/cart-items */
    public function index()
    {
        return response()->json(
            CartItem::with(['cart', 'product'])->latest()->get()
        );
    }

    /** POST /api/cart-items */
    public function store(Request $request)
    {
        $data = $request->validate([
            'cart_id'    => 'required|exists:carts,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $cartItem = CartItem::create($data);

        return response()->json([
            'message' => 'Cart item created successfully',
            'data' => $cartItem
        ], 201);
    }

    /** GET /api/cart-items/{id} */
    public function show($id)
    {
        return response()->json(
            CartItem::with(['cart', 'product'])->findOrFail($id)
        );
    }

    /** PUT /api/cart-items/{id} */
    public function update(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);

        $data = $request->validate([
            'cart_id'    => 'required|exists:carts,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $cartItem->update($data);

        return response()->json([
            'message' => 'Cart item updated successfully',
            'data' => $cartItem
        ]);
    }

    /** DELETE /api/cart-items/{id} */
    public function destroy($id)
    {
        CartItem::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Cart item deleted successfully'
        ]);
    }
}
