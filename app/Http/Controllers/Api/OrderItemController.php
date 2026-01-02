<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
  
    public function index()
    {
        return response()->json(
            OrderItem::with(['order', 'product'])->latest()->get()
        );
    }

    /** POST /api/order-items */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $orderItem = OrderItem::create($data);

        return response()->json([
            'message' => 'Order item created successfully',
            'data' => $orderItem
        ], 201);
    }

    /** GET /api/order-items/{id} */
    public function show($id)
    {
        return response()->json(
            OrderItem::with(['order', 'product'])->findOrFail($id)
        );
    }

    /** PUT /api/order-items/{id} */
    public function update(Request $request, $id)
    {
        $orderItem = OrderItem::findOrFail($id);

        $data = $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $orderItem->update($data);

        return response()->json([
            'message' => 'Order item updated successfully',
            'data' => $orderItem
        ]);
    }

    /** DELETE /api/order-items/{id} */
    public function destroy($id)
    {
        OrderItem::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Order item deleted successfully'
        ]);
    }
}
