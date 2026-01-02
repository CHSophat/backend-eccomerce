<?php

// app/Http/Controllers/Api/PaymentController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /** GET /api/payments */
    public function index()
    {
        return response()->json(
            Payment::with('order')->latest()->get()
        );
    }

    /** POST /api/payments */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'payment_method' => 'required|in:card,paypal,stripe,cod,qr',
            'transaction_id' => 'required|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'status'         => 'required|in:pending,success,failed,refunded',
        ]);

        $payment = Payment::create($data);

        return response()->json([
            'message' => 'Payment created successfully',
            'data' => $payment
        ], 201);
    }

    /** GET /api/payments/{id} */
    public function show($id)
    {
        return response()->json(
            Payment::with('order')->findOrFail($id)
        );
    }

    /** PUT /api/payments/{id} */
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $data = $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'payment_method' => 'required|in:card,paypal,stripe,cod,qr',
            'transaction_id' => 'required|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'status'         => 'required|in:pending,success,failed,refunded',
        ]);

        $payment->update($data);

        return response()->json([
            'message' => 'Payment updated successfully',
            'data' => $payment
        ]);
    }

    /** DELETE /api/payments/{id} */
    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Payment deleted successfully'
        ]);
    }
}

