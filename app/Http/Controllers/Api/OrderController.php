<?php

// app/Http/Controllers/Api/OrderController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /** GET /api/orders */
    public function index()
    {
        return response()->json(
            Order::with('user')->latest()->get()
        );
    }

    /** POST /api/orders */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'total_amount'  => 'required|numeric|min:0',
            'status'        => 'in:pending,paid,processing,shipped,delivered,cancelled',
            'payment_status'=> 'in:unpaid,paid,refunded',
        ]);

        $data['order_number'] = 'ORD-' . Str::upper(Str::random(8));

        $order = Order::create($data);

        return response()->json([
            'message' => 'Order created successfully',
            'data' => $order
        ], 201);
    }

    /** GET /api/orders/{id} */
    public function show($id)
    {
        return response()->json(
            Order::with('user')->findOrFail($id)
        );
    }

    /** PUT /api/orders/{id} */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $data = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'total_amount'  => 'required|numeric|min:0',
            'status'        => 'in:pending,paid,processing,shipped,delivered,cancelled',
            'payment_status'=> 'in:unpaid,paid,refunded',
        ]);

        $order->update($data);

        return response()->json([
            'message' => 'Order updated successfully',
            'data' => $order
        ]);
    }

    /** DELETE /api/orders/{id} */
    public function destroy($id)
    {
        Order::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Order deleted successfully'
        ]);
    }
}

