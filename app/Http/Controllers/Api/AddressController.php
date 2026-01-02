<?php

// app/Http/Controllers/Api/AddressController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /** GET /api/addresses */
    public function index()
    {
        return response()->json(
            Address::with('user')->latest()->get()
        );
    }

    /** POST /api/addresses */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'full_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string',
            'city'       => 'required|string|max:100',
            'country'    => 'required|string|max:100',
            'postal_code'=> 'required|string|max:20',
        ]);

        $address = Address::create($data);

        return response()->json([
            'message' => 'Address created successfully',
            'data' => $address
        ], 201);
    }

    /** GET /api/addresses/{id} */
    public function show($id)
    {
        return response()->json(
            Address::with('user')->findOrFail($id)
        );
    }

    /** PUT /api/addresses/{id} */
    public function update(Request $request, $id)
    {
        $address = Address::findOrFail($id);

        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'full_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string',
            'city'       => 'required|string|max:100',
            'country'    => 'required|string|max:100',
            'postal_code'=> 'required|string|max:20',
        ]);

        $address->update($data);

        return response()->json([
            'message' => 'Address updated successfully',
            'data' => $address
        ]);
    }

    /** DELETE /api/addresses/{id} */
    public function destroy($id)
    {
        Address::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Address deleted successfully'
        ]);
    }
}
