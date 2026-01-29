<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CashOutController;

Route::get('/', function () {
    return view('welcome');
});

// Catalog Routes
Route::get('/catalogs', [CatalogController::class, 'index'])->name('catalogs.index');
Route::get('/catalogs/create', function() { return view('catalogs.create'); })->name('catalogs.create');
Route::post('/catalogs', [CatalogController::class, 'store'])->name('catalogs.store');
Route::get('/catalogs/{catalog}', [CatalogController::class, 'show'])->name('catalogs.show');
Route::get('/catalogs/{catalog}/edit', function($id) {
    $catalog = \App\Models\Catalog::findOrFail($id);
    return view('catalogs.edit', compact('catalog'));
})->name('catalogs.edit');
Route::put('/catalogs/{catalog}', [CatalogController::class, 'update'])->name('catalogs.update');
Route::delete('/catalogs/{catalog}', [CatalogController::class, 'destroy'])->name('catalogs.destroy');

// Cash Out Routes
Route::get('/cash-out', [CashOutController::class, 'index'])->name('cash-out.index');
Route::get('/cash-out/create', function() { return view('cash-out.create'); })->name('cash-out.create');
Route::post('/cash-out', [CashOutController::class, 'store'])->name('cash-out.store');
Route::get('/cash-out/{cashOut}', [CashOutController::class, 'show'])->name('cash-out.show');
Route::get('/cash-out/{cashOut}/edit', function($id) {
    $cashOut = \App\Models\CashOut::findOrFail($id);
    return view('cash-out.edit', compact('cashOut'));
})->name('cash-out.edit');
Route::put('/cash-out/{cashOut}', [CashOutController::class, 'update'])->name('cash-out.update');
Route::delete('/cash-out/{cashOut}', [CashOutController::class, 'destroy'])->name('cash-out.destroy');
