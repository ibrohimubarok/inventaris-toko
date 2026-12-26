<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;

class ReportController extends Controller
{
    public function lowStock(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $items = Item::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('stock')
            ->orderBy('name')
            ->get();

        return view('reports.low-stock', compact('items', 'categories'));
    }
}
