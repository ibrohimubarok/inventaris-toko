<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockMovement;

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

    public function createOut()
    {
        $items = Item::where('stock', '>', 0)->orderBy('name')->get();

        return view('stock.out', compact('items'));
    }

    public function storeOut(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $item = Item::findOrFail($validated['item_id']);
        $item->recordMovement('out', (int) $validated['quantity'], $validated['note'] ?? null);

        $message = "Stok {$item->name} berkurang {$validated['quantity']}. Stok sekarang: {$item->stock}.";

        if ($item->stock <= $item->min_stock) {
            $message .= ' Perhatian: stok sudah menipis.';
        }

        return redirect()->route('items.index')->with('success', $message);
    }

    public function index()
    {
        $movements = StockMovement::with('item')->latest()->paginate(20);

        return view('stock.history', compact('movements'));
    }
}
