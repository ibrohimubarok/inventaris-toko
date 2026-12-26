<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalItems' => Item::count(),
            'totalCategories' => Category::count(),
            'lowStockCount' => Item::whereColumn('stock', '<=', 'min_stock')->count(),
            'recentMovements' => StockMovement::with('item')->latest()->take(5)->get(),
        ]);
    }
}
