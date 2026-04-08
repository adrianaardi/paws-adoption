<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display inventory list
     */
    public function index()
    {
        // Show low stock first
        $items = Inventory::orderBy('quantity', 'asc')->get();
        return view('inventory.index', compact('items'));
    }

    /**
     * Show create inventory form
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Store new inventory item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name'   => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'quantity'    => 'required|integer|min:0',
            'unit'        => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
        ]);

        Inventory::create($validated);

        return redirect('/inventory')
            ->with('success', 'Item added to inventory!');
    }

    /**
     * Show edit inventory form
     */
    public function edit($id)
    {
        $item = Inventory::findOrFail($id);
        return view('inventory.edit', compact('item'));
    }

    /**
     * Update inventory item
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'item_name'   => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'quantity'    => 'required|integer|min:0',
            'unit'        => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
        ]);

        $item = Inventory::findOrFail($id);
        $item->update($validated);

        return redirect('/inventory')
            ->with('success', 'Inventory item updated successfully!');
    }

    /**
     * Delete inventory item
     */
    public function destroy($id)
    {
        $item = Inventory::findOrFail($id);
        $item->delete();

        return redirect('/inventory')
            ->with('success', 'Inventory item deleted successfully!');
    }

public function useItem(Request $request, $id)
    {
        $request->validate([
            'used_quantity' => 'required|integer|min:1',
        ]);

        $item = Inventory::findOrFail($id);

        // ❌ Prevent negative stock
        if ($request->used_quantity > $item->quantity) {
            return back()->withErrors([
                'used_quantity' => 'Used quantity exceeds available stock.',
            ]);
        }

        // ✅ Deduct stock
        $item->quantity -= $request->used_quantity;
        $item->save(); // updates updated_at automatically

        return redirect('/inventory')
            ->with('success', 'Inventory usage recorded successfully.');
    }}
