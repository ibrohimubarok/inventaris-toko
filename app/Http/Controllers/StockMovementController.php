<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class StockMovementController extends Controller
{
    public function createIn()
    {
        $items = Item::orderBy('name')->get();

        return view('stock.in', compact('items'));
    }

    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $item = Item::findOrFail($validated['item_id']);
        $item->recordMovement('in', (int) $validated['quantity'], $validated['note'] ?? null);

        return redirect()->route('items.index')
            ->with('success', "Stok {$item->name} bertambah {$validated['quantity']}. Stok sekarang: {$item->stock}.");
    }
}
