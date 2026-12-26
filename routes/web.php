<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('items', ItemController::class)->except(['show']);
    Route::get('/stock/in', [StockMovementController::class, 'createIn'])->name('stock.in.create');
    Route::post('/stock/in', [StockMovementController::class, 'storeIn'])->name('stock.in.store');
    Route::get('/stock/out', [StockMovementController::class, 'createOut'])->name('stock.out.create');
    Route::post('/stock/out', [StockMovementController::class, 'storeOut'])->name('stock.out.store');
    Route::get('/stock/history', [StockMovementController::class, 'index'])->name('stock.history');
    Route::get('/reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.low-stock');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
