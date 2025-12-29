<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Http\Resources\InventoryResource;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('low_stock')) {
            $query->whereColumn('quantity', '<=', 'min_stock_level');
        }

        $inventory = $query->paginate(15);

        return InventoryResource::collection($inventory);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'quantity' => 'required|integer',
            'unit' => 'required|string',
            'unit_price' => 'required|numeric',
            'min_stock_level' => 'required|integer',
            'supplier' => 'nullable|string',
            'expiry_date' => 'nullable|date',
        ]);

        $item = Inventory::create($validated);

        return new InventoryResource($item);
    }

    public function show(Inventory $inventory)
    {
        return new InventoryResource($inventory);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'category' => 'sometimes|string',
            'quantity' => 'sometimes|integer',
            'unit' => 'sometimes|string',
            'unit_price' => 'sometimes|numeric',
            'min_stock_level' => 'sometimes|integer',
            'supplier' => 'nullable|string',
            'expiry_date' => 'nullable|date',
        ]);

        $inventory->update($validated);

        return new InventoryResource($inventory);
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return response()->json(['message' => 'Inventory item deleted successfully']);
    }

    public function adjustStock(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:add,subtract',
            'reason' => 'required|string',
        ]);

        if ($validated['type'] === 'add') {
            $inventory->increment('quantity', $validated['quantity']);
        } else {
            $inventory->decrement('quantity', $validated['quantity']);
        }

        $inventory->transactions()->create([
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'reason' => $validated['reason'],
        ]);

        return new InventoryResource($inventory);
    }

    public function recordUsage(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer',
            'treatment_id' => 'nullable|exists:treatments,id',
            'notes' => 'nullable|string',
        ]);

        $inventory->decrement('quantity', $validated['quantity']);

        $inventory->usages()->create($validated);

        return new InventoryResource($inventory);
    }
}