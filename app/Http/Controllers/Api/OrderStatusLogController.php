<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;

class OrderStatusLogController extends Controller
{

    public function index()
    {
        return response()->json(
            OrderStatusLog::with('order')->latest('changed_at')->get()
        );
    }

  
    public function orderLogs($orderId)
    {
        return response()->json(
            OrderStatusLog::where('order_id', $orderId)
                ->orderBy('changed_at', 'asc')
                ->get()
        );
    }

    /** POST /api/order-status-logs */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status'   => 'required|string|max:50',
        ]);

        $log = OrderStatusLog::create($data);

        return response()->json([
            'message' => 'Order status log created',
            'data' => $log
        ], 201);
    }

    /** DELETE /api/order-status-logs/{id} */
    public function destroy($id)
    {
        OrderStatusLog::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Order status log deleted'
        ]);
    }
}

