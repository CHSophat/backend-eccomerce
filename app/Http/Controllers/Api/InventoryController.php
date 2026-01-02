<?php

// app/Http/Controllers/Api/InventoryController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /** GET /api/inventories */
    public function index()
    {
        return response()->json(
            Inventory::with('product')->latest()->get()
        );
    }

    /** POST /api/inventories */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:0',
            'low_stock_alert'=> 'nullable|integer|min:0',
        ]);

        $inventory = Inventory::create($data);

        return response()->json([
            'message' => 'Inventory created successfully',
            'data' => $inventory
        ], 201);
    }

    /** GET /api/inventories/{id} */
    public function show($id)
    {
        return response()->json(
            Inventory::with('product')->findOrFail($id)
        );
    }

    /** PUT /api/inventories/{id} */
    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $data = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:0',
            'low_stock_alert'=> 'nullable|integer|min:0',
        ]);

        $inventory->update($data);

        return response()->json([
            'message' => 'Inventory updated successfully',
            'data' => $inventory
        ]);
    }

    /** DELETE /api/inventories/{id} */
    public function destroy($id)
    {
        Inventory::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Inventory deleted successfully'
        ]);
    }
}
