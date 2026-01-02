<?php

// app/Http/Controllers/Api/CartController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** GET /api/carts */
    public function index()
    {
        return response()->json(
            Cart::with('user')->latest()->get()
        );
    }

    /** POST /api/carts */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'nullable|exists:users,id',
            'session_id' => 'required|string|max:255'
        ]);

        $cart = Cart::create($data);

        return response()->json([
            'message' => 'Cart created successfully',
            'data' => $cart
        ], 201);
    }

    /** GET /api/carts/{id} */
    public function show($id)
    {
        return response()->json(
            Cart::with('user')->findOrFail($id)
        );
    }

    /** PUT /api/carts/{id} */
    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);

        $data = $request->validate([
            'user_id'    => 'nullable|exists:users,id',
            'session_id' => 'required|string|max:255'
        ]);

        $cart->update($data);

        return response()->json([
            'message' => 'Cart updated successfully',
            'data' => $cart
        ]);
    }

    /** DELETE /api/carts/{id} */
    public function destroy($id)
    {
        Cart::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Cart deleted successfully'
        ]);
    }
}

