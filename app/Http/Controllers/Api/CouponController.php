<?php

// app/Http/Controllers/Api/CouponController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /** GET /api/coupons */
    public function index()
    {
        return response()->json(Coupon::latest()->get());
    }

    /** POST /api/coupons */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code'      => 'required|string|max:50|unique:coupons,code',
            'type'      => 'required|in:percentage,fixed',
            'value'     => 'required|numeric|min:0',
            'min_order' => 'required|numeric|min:0',
            'expires_at'=> 'nullable|date',
            'status'    => 'boolean'
        ]);

        $coupon = Coupon::create($data);

        return response()->json([
            'message' => 'Coupon created successfully',
            'data' => $coupon
        ], 201);
    }

    /** GET /api/coupons/{id} */
    public function show($id)
    {
        return response()->json(Coupon::findOrFail($id));
    }

    /** PUT /api/coupons/{id} */
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $request->validate([
            'code'      => 'required|string|max:50|unique:coupons,code,'.$id,
            'type'      => 'required|in:percentage,fixed',
            'value'     => 'required|numeric|min:0',
            'min_order' => 'required|numeric|min:0',
            'expires_at'=> 'nullable|date',
            'status'    => 'boolean'
        ]);

        $coupon->update($data);

        return response()->json([
            'message' => 'Coupon updated successfully',
            'data' => $coupon
        ]);
    }

    /** DELETE /api/coupons/{id} */
    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully'
        ]);
    }
}
